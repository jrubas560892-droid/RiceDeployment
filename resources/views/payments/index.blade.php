<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 mb-6 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium mb-4">Process Payment for Order</h3>
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf
                    <div class="flex gap-4">
                        <select name="order_id" class="block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Select Unpaid Order --</option>
                            @foreach($unpaidOrders as $order)
                                <option value="{{ $order->id }}">
                                    Order #{{ $order->id }} - {{ $order->riceProduct->name }} (₱{{ $order->total_amount }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                            Mark as Paid
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Payment History</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Paid</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($payments as $payment)
                            <tr>
                                <td class="px-6 py-4">#{{ $payment->order_id }}</td>
                                <td class="px-6 py-4">₱{{ number_format($payment->amount_paid, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $payment->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>