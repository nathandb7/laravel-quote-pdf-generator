<aside class="totals-card" data-quote-totals>
    <div><span>Subtotal</span><strong data-total-subtotal>${{ number_format((float) ($quote->subtotal ?? 0), 2) }}</strong></div>
    <div><span>Descuento</span><strong data-total-discount>${{ number_format((float) ($quote->discount_total ?? 0), 2) }}</strong></div>
    <div><span>Impuestos</span><strong data-total-tax>${{ number_format((float) ($quote->tax_total ?? 0), 2) }}</strong></div>
    <div class="grand-total"><span>Total</span><strong data-total-grand>${{ number_format((float) ($quote->total ?? 0), 2) }}</strong></div>
</aside>
