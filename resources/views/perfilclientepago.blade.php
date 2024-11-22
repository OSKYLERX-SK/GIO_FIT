<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stripe Form</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        .StripeElement {
            box-sizing: border-box;
            height: 40px;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: white;
            box-shadow: 0 1px 3px 0 #e6ebf1;
            transition: box-shadow 150ms ease;
        }
        .StripeElement--focus {
            box-shadow: 0 1px 3px 0 #cfd7df;
        }
        .StripeElement--invalid {
            border-color: #fa755a;
        }
    </style>
</head>
<body>
    <form id="payment-form" action="/payment" method="POST">
        @csrf
        <div id="card-element" class="StripeElement">
            <!-- Stripe Elements will be inserted here -->
        </div>
        <button type="submit" id="submit-button">Pagar</button>
    </form>

    <script>
        const stripe = Stripe('{{ env('STRIPE_KEY') }}'); // Usar clave pública
        const elements = stripe.elements();

        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const { error, paymentMethod } = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
            });

            if (error) {
                console.error(error);
            } else {
                // Agregar paymentMethod.id al formulario y enviarlo
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'payment_method';
                hiddenInput.value = paymentMethod.id;
                form.appendChild(hiddenInput);

                form.submit();
            }
        });
    </script>
</body>
</html>
