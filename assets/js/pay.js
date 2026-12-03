/* Square Web Payments SDK — card entry on pay.php.
   The card never reaches our server: the SDK returns a single-use token
   which the form posts to /pay-process.php. */
(function () {
  'use strict';

  var config = window.IB_SQUARE;
  var form = document.getElementById('payForm');
  if (!config || !form || typeof window.Square === 'undefined') {
    if (form) showCardError('Card entry could not load. Please refresh, or call us to pay by phone.');
    return;
  }

  var payButton = document.getElementById('payButton');
  var sourceInput = document.getElementById('sourceId');
  var amountInput = document.getElementById('amount');
  var errorSlot = document.getElementById('cardError');
  var card = null;
  var submitting = false;

  function showCardError(message) {
    if (!errorSlot) return;
    errorSlot.textContent = message;
    errorSlot.hidden = false;
  }

  function clearCardError() {
    if (!errorSlot) return;
    errorSlot.textContent = '';
    errorSlot.hidden = true;
  }

  function setBusy(busy, label) {
    submitting = busy;
    if (!payButton) return;
    payButton.disabled = busy;
    payButton.textContent = busy ? (label || 'Processing…') : 'Pay securely';
  }

  /* Quick-select amount buttons -------------------------------------- */
  document.querySelectorAll('.amount-preset').forEach(function (button) {
    button.addEventListener('click', function () {
      document.querySelectorAll('.amount-preset').forEach(function (other) {
        other.classList.remove('is-active');
        other.setAttribute('aria-pressed', 'false');
      });
      button.classList.add('is-active');
      button.setAttribute('aria-pressed', 'true');
      if (amountInput) {
        amountInput.value = button.dataset.amount || '';
        amountInput.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });
  });

  /* Typing a custom amount clears the preset selection */
  if (amountInput) {
    amountInput.addEventListener('input', function () {
      var typed = amountInput.value.replace(/[^0-9.]/g, '');
      document.querySelectorAll('.amount-preset').forEach(function (button) {
        if (button.dataset.amount !== typed) {
          button.classList.remove('is-active');
          button.setAttribute('aria-pressed', 'false');
        }
      });
    });
  }

  /* Attach Square's hosted card field --------------------------------- */
  async function initialize() {
    var payments;
    try {
      payments = window.Square.payments(config.appId, config.locationId);
    } catch (error) {
      showCardError('Card entry is unavailable right now. Please call us to pay by phone.');
      setBusy(true, 'Unavailable');
      return;
    }

    try {
      card = await payments.card({
        style: {
          input: { fontSize: '16px' },
          '.input-container': { borderRadius: '8px' }
        }
      });
      await card.attach('#card-container');
    } catch (error) {
      showCardError('Card entry could not load. Please refresh the page, or call us to pay by phone.');
      setBusy(true, 'Unavailable');
    }
  }

  /* Tokenize, then let the form post the token ------------------------ */
  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    if (submitting || !card) return;

    clearCardError();

    var amount = parseFloat((amountInput && amountInput.value || '').replace(/[^0-9.]/g, ''));
    if (!amount || amount <= 0) {
      showCardError('Enter the amount you want to pay before continuing.');
      if (amountInput) amountInput.focus();
      return;
    }

    setBusy(true);

    try {
      var result = await card.tokenize();

      if (result.status === 'OK') {
        sourceInput.value = result.token;
        form.submit();   // server charges the token and redirects
        return;
      }

      var detail = (result.errors && result.errors[0] && result.errors[0].message)
        ? result.errors[0].message
        : 'Please check your card details and try again.';
      showCardError(detail);
    } catch (error) {
      showCardError('We could not read that card. Please check the details and try again.');
    }

    setBusy(false);
  });

  initialize();
})();
