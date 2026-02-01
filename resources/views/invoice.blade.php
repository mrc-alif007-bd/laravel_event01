<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
body{background:#111;font-family:Segoe UI,Arial;padding:30px}
.actions{text-align:center;margin-bottom:20px}
.actions button{padding:10px 18px;border:none;border-radius:6px;color:#fff;cursor:pointer;font-size:14px}
.print{background:#28a745}
.pdf{background:#007bff}
.invoice{max-width:700px;margin:auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 20px 40px rgba(0,0,0,.4)}
.header{display:flex;justify-content:space-between;margin-bottom:25px}
.header h1{margin:0;color:#007bff}
.company{text-align:right;font-size:14px;color:#555}
.info p{margin:5px 0;font-size:14px}
table{width:100%;border-collapse:collapse;margin:25px 0}
th,td{border:1px solid #ddd;padding:12px;font-size:14px}
thead{background:#f2f2f2}
.total{text-align:right;font-size:16px}
.total strong{font-size:20px}
.status span{background:#28a745;color:#fff;padding:5px 12px;border-radius:20px;font-size:12px}
.footer{text-align:center;font-size:12px;color:#777;margin-top:30px}

@media print{
body{background:#fff;padding:0}
.actions{display:none}
.invoice{box-shadow:none;border-radius:0}
}
</style>
</head>

<body>

<div class="actions">
    <button class="print" onclick="window.print()">Print</button>
    <button class="pdf" onclick="downloadPDF()">Download PDF</button>
</div>

<div class="invoice" id="invoice">

    <div class="header">
        <div>
            <h1>INVOICE</h1>
            <p><strong>Invoice No:</strong> {{ $booking->invoice_number }}</p>
            <p><strong>Date:</strong> {{ now()->format('d M Y, h:i A') }}</p>
        </div>
        <div class="company">
            <strong>Your Company</strong><br>
            support@yourcompany.com<br>
            +880-XXXX-XXXX
        </div>
    </div>

    <div class="info">
        <p><strong>Billed To:</strong> {{ $booking->name }}</p>
        <p><strong>Email:</strong> {{ $booking->email }}</p>
        <p><strong>Event:</strong> {{ $booking->event->title ?? 'N/A' }}</p>
        <p><strong>Transaction ID:</strong> {{ $booking->transaction_id ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Event Ticket</td>
                <td>{{ $booking->number_of_ticket }}</td>
                <td>${{ number_format($booking->total_amount / max($booking->number_of_ticket,1), 2) }}</td>
                <td>${{ number_format($booking->total_amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        <p>Total Paid</p>
        <strong>${{ number_format($booking->total_amount, 2) }}</strong>
    </div>

    <div class="status">
        Payment Status:
        <span>{{ ucfirst($booking->payment_status ?? 'paid') }}</span>
    </div>

    <div class="footer">
        Thank you for your purchase.<br>
        This invoice was generated electronically.
    </div>

</div>

<script>
function downloadPDF() {
    html2pdf().set({
        margin:10,
        filename:'invoice-{{ $booking->invoice_number }}.pdf',
        image:{type:'jpeg',quality:0.98},
        html2canvas:{scale:2},
        jsPDF:{unit:'mm',format:'a4',orientation:'portrait'}
    }).from(document.getElementById('invoice')).save();
}
</script>

</body>
</html>
