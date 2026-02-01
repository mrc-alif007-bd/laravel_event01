<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Secure Payment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap (optional) -->
    <link href="frontend/css/bootstrap.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top, #222 0%, #000 60%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #fff;
        }

        .payment-card {
            width: 100%;
            max-width: 480px;
            background: linear-gradient(145deg, #1a1a1a, #111);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8);
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .payment-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.9);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        label {
            font-size: 13px;
            color: #bbb;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            width: 100%;
            background: #222;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 11px 12px;
            color: #fff;
            font-size: 14px;
            transition: border 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #4cafef;
            box-shadow: 0 0 0 2px rgba(76, 175, 239, 0.25);
        }

        .row-flex {
            display: flex;
            gap: 12px;
        }

        .btn-pay {
            width: 100%;
            margin-top: 10px;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #4cafef, #3a8fdc);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-pay:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(76, 175, 239, 0.4);
        }

        .details {
            background: #161616;
            border-radius: 10px;
            padding: 12px;
            font-size: 14px;
            margin-top: 15px;
            line-height: 1.6;
        }

        .details span {
            color: #aaa;
        }

        .error-box {
            background: #ff4d4d;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 18px;
        }
    </style>
</head>

<body>

    <div class="payment-card">

        <h2>Secure Payment</h2>

        {{-- Laravel Errors --}}
        @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('payment.complete', ['bookingId' => $booking->id]) }}">
            @csrf

            <div class="mb-3">
                <label>Name on Card</label>
                <input type="text" name="card_name" class="form-control" placeholder="John Doe" required>
            </div>

            <div class="mb-3">
                <label>Card Number</label>
                <input type="text" id="card-number" name="card_number"
                    class="form-control"
                    placeholder="4242 4242 4242 4242"
                    maxlength="19"
                    inputmode="numeric"
                    required>
            </div>

            <div class="row-flex mb-3">
                <div style="flex:1">
                    <label>Expiry (MM/YY)</label>
                    <input type="text" id="expiry" name="expiry"
                        class="form-control"
                        placeholder="MM/YY"
                        maxlength="5"
                        required>
                </div>

                <div style="flex:1">
                    <label>CVV</label>
                    <input type="password" id="cvv" name="cvv"
                        class="form-control"
                        placeholder="123"
                        maxlength="3"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label>Amount</label>
                <input type="text" class="form-control" value="{{ $booking->total_amount }}" readonly>
            </div>

            <div class="details">
                <div><span>Name:</span> {{ $booking->name }}</div>
                <div><span>Tickets:</span> {{ $booking->number_of_ticket }}</div>
                <div><span>Event:</span> {{ $booking->event->title ?? 'N/A' }}</div>
            </div>

            <button type="submit" class="btn-pay">Pay Now</button>
        </form>

        <div class="footer-note">
            Demo payment only • No real transaction
        </div>
    </div>

    <script>
        // Card formatting
        document.getElementById('card-number').addEventListener('input', e => {
            let v = e.target.value.replace(/\D/g, '').substring(0, 16);
            e.target.value = v.replace(/(.{4})/g, '$1 ').trim();
        });

        // Expiry formatting
        document.getElementById('expiry').addEventListener('input', e => {
            let v = e.target.value.replace(/\D/g, '').substring(0, 4);
            if (v.length > 2) v = v.substring(0, 2) + '/' + v.substring(2);
            e.target.value = v;
        });

        // CVV formatting
        document.getElementById('cvv').addEventListener('input', e => {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 3);
        });
    </script>

</body>

</html>