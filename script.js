// Short helper: get an element by its id
const $ = id => document.getElementById(id);
const form = $('chamaForm');
const TARGET = 2000; // monthly target in KES

// Don't allow dates in the future
$('payment_date').max = new Date().toISOString().split('T')[0];

// Show an error message under a field (empty message = clear the error)
function setErr(el, msg) {
  el.closest('.field').querySelector('.err').textContent = msg;
  if (el.classList) el.classList.toggle('invalid', msg !== '');
  return msg === '';
}

// Check every field. Returns true only if all are valid.
function validate() {
  let ok = true;
  ok = setErr($('member_name'), /^[A-Za-z][A-Za-z .'-]{2,}$/.test($('member_name').value.trim()) ? '' : 'Enter a valid name (letters only).') && ok;
  ok = setErr($('phone'), /^(\+?254|0)[17]\d{8}$/.test($('phone').value.replace(/\s/g, '')) ? '' : 'Enter a valid Kenyan number e.g. 0712345678.') && ok;
  ok = setErr($('chama_name'), $('chama_name').value.trim().length >= 3 ? '' : 'Enter the chama name.') && ok;
  ok = setErr($('month_paid'), $('month_paid').value ? '' : 'Select the month.') && ok;
  ok = setErr($('amount'), +$('amount').value > 0 ? '' : 'Amount must be more than 0.') && ok;

  const method = form.querySelector('input[name=payment_method]:checked');
  form.querySelector('input[name=payment_method]').closest('.field').querySelector('.err').textContent = method ? '' : 'Choose a payment method.';
  if (!method) ok = false;

  if (method && method.value === 'M-Pesa') {
    ok = setErr($('mpesa_code'), /^[A-Z0-9]{10}$/.test($('mpesa_code').value) ? '' : 'Code must be 10 letters/numbers.') && ok;
  }
  const d = $('payment_date');
  ok = setErr(d, d.value && d.value <= d.max ? '' : 'Pick a valid date (not in the future).') && ok;
  return ok;
}

// Stop the form from sending if something is wrong
form.addEventListener('submit', e => { if (!validate()) e.preventDefault(); });

// Feature 1: progress bar showing amount vs monthly target
$('amount').addEventListener('input', () => {
  const pct = Math.min(100, (+$('amount').value / TARGET) * 100);
  $('barFill').style.width = pct + '%';
  $('target').textContent = pct >= 100 ? '🎉 Target reached!' : 'Monthly target: KES 2,000';
});

// Feature 2: show the M-Pesa code box only when M-Pesa is selected
form.querySelectorAll('input[name=payment_method]').forEach(r =>
  r.addEventListener('change', () => { $('codeBox').hidden = (r.value !== 'M-Pesa'); }));

// Feature 3: automatically turn the M-Pesa code into capitals
$('mpesa_code').addEventListener('input', e => { e.target.value = e.target.value.toUpperCase(); });
