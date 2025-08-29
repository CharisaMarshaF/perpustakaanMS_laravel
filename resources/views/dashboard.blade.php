@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-12 gap-6">

    <!-- SUMMARY CARDS -->
    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
        <div class="report-box zoom-in">
            <div class="box p-5">
                <div class="flex">
                    <i data-lucide="user" class="report-box__icon text-primary"></i>
                </div>
                <div class="text-3xl font-medium leading-8 mt-6">{{ $totalMembers }}</div>
                <div class="text-base text-slate-500 mt-1">Total Members</div>
            </div>
        </div>
    </div>

    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
        <div class="report-box zoom-in">
            <div class="box p-5">
                <div class="flex">
                    <i data-lucide="shopping-cart" class="report-box__icon text-warning"></i>
                </div>
                <div class="text-3xl font-medium leading-8 mt-6">{{ $totalLoans }}</div>
                <div class="text-base text-slate-500 mt-1">Total Loans</div>
            </div>
        </div>
    </div>

    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
        <div class="report-box zoom-in">
            <div class="box p-5">
                <div class="flex">
                    <i data-lucide="credit-card" class="report-box__icon text-danger"></i>
                </div>
                <div class="text-3xl font-medium leading-8 mt-6">Rp {{ number_format($totalFines, 0, ',', '.') }}</div>
                <div class="text-base text-slate-500 mt-1">Total Fines</div>
            </div>
        </div>
    </div>
    <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
    <div class="report-box zoom-in">
        <div class="box p-5">
            <div class="flex">
                <i data-lucide="book" class="report-box__icon text-success"></i>
            </div>
            <div class="text-3xl font-medium leading-8 mt-6">{{ $totalBooks }}</div>
            <div class="text-base text-slate-500 mt-1">Total Books</div>
        </div>
    </div>
</div>

</div>

<!-- CHART: Loans Per Month -->
{{-- <div class="col-span-12 mt-6 intro-y box p-5">
    <h2 class="text-lg font-medium truncate mr-5 mb-5">Monthly Loans</h2>
    <canvas id="loansChart" class="mt-3"></canvas>
</div> --}}

<!-- TABLE: Latest Loans -->
<div class="col-span-12 mt-6 intro-y overflow-auto lg:overflow-visible">
    <table class="table table-report sm:mt-2">
        <thead>
            <tr>
                <th>Member</th>
                <th>Book Title</th>
                <th class="text-center">Loan Date</th>
                <th class="text-center">Return Date</th>
                <th class="text-center">Fine</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestLoans as $loan)
            <tr class="intro-x">
                <td class="!py-3.5">
                    <div class="flex items-center">
                        <div class="ml-4">
                            <a href="javascript:;" class="font-medium whitespace-nowrap">{{ $loan->member->name }}</a>
                            <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5">{{ $loan->member->email }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $loan->details->pluck('book.title')->join(', ') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}</td>
                <td class="text-center">Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No loans found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('loansChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Loans per Month',
            data: @json($loansPerMonth),
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, stepSize: 1 }
        }
    }
});
</script>
@endsection
