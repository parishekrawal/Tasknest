<x-app-layout>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ config('services.razorpay.key') }}",
        "amount": "{{ $order['amount'] }}",
        "currency": "INR",
        "name": "TaskNest Business Plan",
        "description": "Upgrade to Business Plan",
        "order_id": "{{ $order['id'] }}",
        "handler": function (response){
            alert("Payment ID: " + response.razorpay_payment_id);
        },

        "handler": function (response){
                window.location.href = "{{ route('payments.success') }}"
                    + "?payment_id=" + response.razorpay_payment_id
                    + "&order_id=" + response.razorpay_order_id;
        },

        "prefill": {
            "name": "{{ auth()->user()->name }}",
            "email": "{{ auth()->user()->email }}",
            "contact": "{{ auth()->user()->phone }}"
        },

        "modal": {
            "ondismiss": function(){
                window.location.href = "{{ route('payments.form') }}";
            }
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
</script>
</x-app-layout>