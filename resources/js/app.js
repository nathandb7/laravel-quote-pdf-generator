const money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });

function parseNumber(value) {
  return Math.max(Number.parseFloat(value || '0') || 0, 0);
}

function recalculate(form) {
  const rows = form.querySelectorAll('[data-item-row]');
  let subtotal = 0;

  rows.forEach((row, index) => {
    const quantity = parseNumber(row.querySelector('[data-item-quantity]')?.value);
    const price = parseNumber(row.querySelector('[data-item-price]')?.value);
    const total = quantity * price;
    subtotal += total;
    row.querySelector('[data-item-total]').value = money.format(total);
    row.querySelector('[data-sort-order]').value = index;
  });

  const discountType = document.querySelector('[data-discount-type]')?.value;
  const discountValue = parseNumber(document.querySelector('[data-discount-value]')?.value);
  const taxRate = parseNumber(document.querySelector('[data-tax-rate]')?.value);
  const discount = discountType === 'percentage'
    ? Math.min(subtotal * discountValue / 100, subtotal)
    : discountType === 'fixed'
      ? Math.min(discountValue, subtotal)
      : 0;
  const tax = Math.max(subtotal - discount, 0) * taxRate / 100;
  const total = Math.max(subtotal - discount, 0) + tax;

  document.querySelector('[data-total-subtotal]').textContent = money.format(subtotal);
  document.querySelector('[data-total-discount]').textContent = money.format(discount);
  document.querySelector('[data-total-tax]').textContent = money.format(tax);
  document.querySelector('[data-total-grand]').textContent = money.format(total);
}

document.addEventListener('DOMContentLoaded', () => {
  const quoteForm = document.querySelector('[data-quote-form]');
  if (!quoteForm) return;

  const list = document.querySelector('[data-items-list]');
  const template = document.querySelector('[data-item-template]');

  document.addEventListener('input', (event) => {
    if (event.target.closest('form')) recalculate(quoteForm);
  });

  document.querySelector('[data-add-item]')?.addEventListener('click', () => {
    const index = list.querySelectorAll('[data-item-row]').length;
    list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index));
    recalculate(quoteForm);
  });

  list.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove-item]');
    if (!button || list.querySelectorAll('[data-item-row]').length === 1) return;
    button.closest('[data-item-row]').remove();
    recalculate(quoteForm);
  });

  recalculate(quoteForm);
});
