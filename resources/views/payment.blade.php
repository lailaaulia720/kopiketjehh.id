<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
    <script 
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>
</head>
<body>

<script
 src="https://app.sandbox.midtrans.com/snap/snap.js"
 data-client-key="{{ config('midtrans.client_key') }}"></script>

<button id="pay">Bayar</button>

<script>
document.getElementById('pay').onclick = function(){
  snap.pay('{{ $snapToken }}', {
    onSuccess: () => window.location.href = '/akun',
    onPending: () => alert('Menunggu pembayaran'),
    onError: () => alert('Gagal')
  });
}
</script>


</body>
</html>
