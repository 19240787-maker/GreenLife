@extends('layouts.app')

@section('title', 'Checkout - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Pembayaran</h1>
        <p class="mt-2">Selesaikan pembelian tanaman Anda</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
            <h4 class="font-bold mb-2">Mohon perbaiki kesalahan berikut:</h4>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-6">Informasi Pelanggan</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-semibold mb-2">Nama Lengkap *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required 
                                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                            @error('customer_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block font-semibold mb-2">Alamat Email *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" required 
                                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                            @error('customer_email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block font-semibold mb-2">Nomor Telepon *</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required 
                                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                            @error('customer_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-6">Alamat Pengiriman</h2>
                    
                    <div>
                        <label class="block font-semibold mb-2">Alamat Lengkap *</label>
                        <textarea name="shipping_address" required rows="3" 
                                  placeholder="Nama jalan, Nomor rumah, Kecamatan, Kota, Kode Pos"
                                  class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Metode Pembayaran</h2>
                    <input type="hidden" name="payment_method" value="bank_transfer">
                    <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <i class="fas fa-university text-2xl text-green-600"></i>
                            <div>
                                <p class="font-bold text-green-800">Transfer Bank (BCA)</p>
                                <p class="text-xs text-green-600">Pesanan diproses setelah pembayaran dikonfirmasi</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg p-4 text-sm">
                            <div class="grid grid-cols-2 gap-2">
                                <div class="text-gray-500">Nama Bank:</div><div class="font-semibold">Bank BCA</div>
                                <div class="text-gray-500">Nama Rekening:</div><div class="font-semibold">GreenLife Plant Shop</div>
                                <div class="text-gray-500">Nomor Rekening:</div><div class="font-mono font-bold">1234-5678-9012-3456</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">
                    <h2 class="text-2xl font-bold mb-6">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-center">
                                <div class="flex-1">
                                    <p class="font-semibold">{{ $item['product']->name }}</p>
                                    <p class="text-sm text-gray-600">Jumlah: {{ $item['quantity'] }}</p>
                                </div>
                                <span class="font-semibold">@rupiah($item['subtotal'])</span>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="font-semibold">@rupiah($subtotal)</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pajak (8%):</span>
                            <span class="font-semibold">@rupiah($tax)</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t pt-2">
                            <span>Total:</span>
                            <span class="text-nature-green">@rupiah($total)</span>
                        </div>
                    </div>
                    
                    <button type="submit" id="placeOrderBtn"
                            class="w-full bg-nature-green text-white py-3 rounded-full text-center font-semibold hover:bg-dark-green transition mt-6">
                        <i class="fas fa-lock mr-2"></i>Buat Pesanan Sekarang
                    </button>
                    
                    <p class="text-xs text-gray-500 text-center mt-3">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Informasi pembayaran Anda aman dan terenkripsi
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const creditCardFields = document.getElementById('creditCardFields');
    const bankTransferInstructions = document.getElementById('bankTransferInstructions');
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    
    function showPaymentMethod(method) {
        creditCardFields.style.display = 'none';
        bankTransferInstructions.style.display = 'none';
        
        const cardInputs = creditCardFields.querySelectorAll('input');
        
        if (method === 'credit_card') {
            creditCardFields.style.display = 'block';
            placeOrderBtn.innerHTML = '<i class="fas fa-lock mr-2"></i>Proses Pembayaran';
            cardInputs.forEach(input => {
                input.disabled = false;
                input.required = true;
            });
        } else if (method === 'bank_transfer') {
            bankTransferInstructions.style.display = 'block';
            placeOrderBtn.innerHTML = '<i class="fas fa-university mr-2"></i>Buat Pesanan (Transfer)';
            cardInputs.forEach(input => {
                input.disabled = true;
                input.required = false;
                input.value = '';
            });
        }
    }
    
    showPaymentMethod('credit_card');
    
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            showPaymentMethod(this.value);
            
            document.querySelectorAll('.payment-method-option').forEach(option => {
                option.classList.remove('border-nature-green', 'bg-green-50');
            });
            this.closest('label').classList.add('border-nature-green', 'bg-green-50');
        });
    });
    
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        placeOrderBtn.disabled = true;
        placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
    });
});
</script>
@endsection