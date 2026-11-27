<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Support\Db;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuoteRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = trim((string) $request->input('q', ''));

        $quotes = $this->filtered($status, $search)
            ->with('product')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $counts = QuoteRequest::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.quotes.index', compact('quotes', 'counts', 'status', 'search'));
    }

    public function show(QuoteRequest $quote)
    {
        $quote->load('product.category');

        return view('admin.quotes.show', compact('quote'));
    }

    public function update(Request $request, QuoteRequest $quote)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))],
        ]);

        $quote->update($data);

        return back()->with('success', 'Status updated to ' . $quote->status_label . '.');
    }

    public function destroy(QuoteRequest $quote)
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('success', 'Quote request deleted.');
    }

    public function export(Request $request)
    {
        $query = $this->filtered($request->input('status'), trim((string) $request->input('q', '')));
        $filename = 'quote-requests-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Received', 'Status', 'Name', 'Phone', 'Email', 'Product', 'Finish', 'Project type', 'Message']);

            $query->chunkById(500, function ($rows) use ($out) {
                foreach ($rows as $q) {
                    fputcsv($out, array_map([self::class, 'csvSafe'], [
                        $q->id, $q->created_at?->format('Y-m-d H:i'), $q->status, $q->name, $q->phone, $q->email,
                        $q->product_name, $q->material, $q->project_type, $q->message,
                    ]));
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Neutralise spreadsheet formula injection (=, +, -, @ at the start of a cell). */
    public static function csvSafe($value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    private function filtered(?string $status, string $search)
    {
        return QuoteRequest::query()
            ->when($status && array_key_exists($status, QuoteRequest::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . Db::escapeLike($search) . '%';
                $q->where(function ($w) use ($like) {
                    $w->where('name', Db::like(), $like)
                        ->orWhere('email', Db::like(), $like)
                        ->orWhere('phone', Db::like(), $like)
                        ->orWhere('product_name', Db::like(), $like);
                });
            });
    }
}
