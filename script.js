// ---------- Helpers ----------
const PHONE_RE = /^(\+254|0)[17]\d{8}$/;
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const today = new Date().toISOString().split("T")[0];

function showError(input, message) {
  const field = input.closest(".field");
  field.querySelector(".error").textContent = message;
  field.querySelectorAll("input, select, textarea").forEach(el =>
    el.classList.toggle("invalid", message !== ""));
  return message === "";
}

// check(): shows an error when the condition fails; returns true if valid
function check(input, ok, message) { return showError(input, ok ? "" : message); }

function validDate(value) { return value !== "" && value <= today; }

// ---------- Interactive feature 1: block future dates ----------
document.querySelectorAll('input[type="date"]').forEach(d => d.max = today);

// ---------- Interactive feature 2: live character counters ----------
document.querySelectorAll(".counter").forEach(c => {
  const box = document.getElementById(c.dataset.for);
  const update = () => c.textContent = box.value.length + "/" + c.dataset.max;
  box.addEventListener("input", update);
  update();
});

// ---------- Contribution form ----------
const contributionForm = document.getElementById("contributionForm");
if (contributionForm) {
  const f = contributionForm;
  const mpesaBox = document.getElementById("mpesaBox");

  // Interactive feature 3: show M-Pesa code only when M-Pesa is chosen
  f.querySelectorAll('input[name="payment_method"]').forEach(r =>
    r.addEventListener("change", () => {
      const isMpesa = f.querySelector('input[name="payment_method"]:checked').value === "M-Pesa";
      mpesaBox.classList.toggle("hidden", !isMpesa);
      if (!isMpesa) { f.mpesa_code.value = ""; showError(f.mpesa_code, ""); }
    }));

  f.addEventListener("submit", e => {
    const method = f.querySelector('input[name="payment_method"]:checked');
    const amount = parseFloat(f.amount.value);
    const results = [
      check(f.member_id, f.member_id.value !== "", "Please select a member."),
      check(f.amount, amount >= 1 && amount <= 1000000, "Enter an amount between 1 and 1,000,000."),
      check(f.contribution_date, validDate(f.contribution_date.value), "Pick a valid date (not in the future)."),
      check(f.contribution_type, f.contribution_type.value !== "", "Please select a contribution type."),
      check(f.querySelector('input[name="payment_method"]'), !!method, "Choose a payment method."),
      check(f.notes, f.notes.value.length <= 255, "Notes cannot exceed 255 characters.")
    ];
    if (method && method.value === "M-Pesa") {
      results.push(check(f.mpesa_code, /^[A-Za-z0-9]{10}$/.test(f.mpesa_code.value.trim()),
        "M-Pesa code must be 10 letters/numbers."));
    }
    if (results.includes(false)) e.preventDefault();
  });
}

// ---------- Member form ----------
const memberForm = document.getElementById("memberForm");
if (memberForm) {
  const f = memberForm;
  f.addEventListener("submit", e => {
    const results = [
      check(f.full_name, /^[A-Za-z .'-]{3,100}$/.test(f.full_name.value.trim()), "Enter a valid name (letters only, min 3)."),
      check(f.phone, PHONE_RE.test(f.phone.value.trim()), "Enter a valid Kenyan phone number."),
      check(f.email, f.email.value.trim() === "" || EMAIL_RE.test(f.email.value.trim()), "Enter a valid email address."),
      check(f.role, f.role.value !== "", "Please select a role."),
      check(f.date_joined, validDate(f.date_joined.value), "Pick a valid date (not in the future).")
    ];
    if (results.includes(false)) e.preventDefault();
  });
}

// ---------- Loan form ----------
const loanForm = document.getElementById("loanForm");
if (loanForm) {
  const f = loanForm;
  const rate = parseFloat(f.dataset.rate);
  const fmt = n => "KES " + n.toLocaleString("en-KE", { maximumFractionDigits: 2 });

  // Interactive feature 4: live loan repayment calculator
  function recalc() {
    const amount = parseFloat(f.amount.value) || 0;
    const months = parseInt(f.repayment_months.value) || 0;
    const interest = amount * rate / 100;
    const total = amount + interest;
    document.getElementById("calcInterest").textContent = fmt(interest);
    document.getElementById("calcTotal").textContent = fmt(total);
    document.getElementById("calcMonthly").textContent = months ? fmt(total / months) : "KES 0";
  }
  f.amount.addEventListener("input", recalc);
  f.repayment_months.addEventListener("change", recalc);

  f.addEventListener("submit", e => {
    const amount = parseFloat(f.amount.value);
    const results = [
      check(f.member_id, f.member_id.value !== "", "Please select a member."),
      check(f.amount, amount >= 500 && amount <= 500000, "Amount must be between 500 and 500,000."),
      check(f.repayment_months, f.repayment_months.value !== "", "Choose a repayment period."),
      check(f.application_date, validDate(f.application_date.value), "Pick a valid date (not in the future)."),
      check(f.purpose, f.purpose.value.trim().length >= 5, "Describe the purpose (min 5 characters).")
    ];
    if (results.includes(false)) e.preventDefault();
  });
}