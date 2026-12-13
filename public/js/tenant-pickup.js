(() => {
  const form = document.getElementById('pickup-form');
  if (!form) return;
  const labels = JSON.parse(form.dataset.labels);
  const branch = document.getElementById('pickup-branch');
  const fields = document.getElementById('pickup-order-fields');
  const slots = document.getElementById('pickup-slot');
  const type = document.getElementById('pickup-type');
  const zone = document.getElementById('pickup-zone');
  const address = document.getElementById('pickup-address');
  const phone = document.getElementById('pickup-phone');
  const whatsapp = document.getElementById('pickup-whatsapp');
  const paymentNote = document.getElementById('pickup-payment-note');
  const timeFields = document.getElementById('pickup-time-fields');
  const deliveryFields = document.getElementById('pickup-delivery-fields');
  const items = document.getElementById('pickup-items');
  const status = document.getElementById('pickup-status');
  const subtotal = document.getElementById('pickup-subtotal');
  const submit = document.getElementById('pickup-submit');
  const review = document.getElementById('pickup-quote');
  let requestController;
  let catalog;
  let rows = [];
  let pending;
  let quote;

  function clearQuote() {
    quote = undefined;
    subtotal.textContent = '';
    submit.disabled = true;
  }

  form.addEventListener('input', clearQuote);
  document.getElementById('pickup-refresh').addEventListener('click', () => branch.dispatchEvent(new Event('change')));

  function showOrderType() {
    const delivery = type.value === 'delivery';
    timeFields.hidden = delivery;
    slots.disabled = delivery;
    deliveryFields.hidden = !delivery;
    zone.disabled = !delivery;
    address.disabled = !delivery;
    phone.required = delivery || whatsapp.checked;
    paymentNote.textContent = delivery ? labels.cash_on_delivery : labels.pay_at_counter;
    clearQuote();
  }

  type.addEventListener('change', showOrderType);
  whatsapp.addEventListener('change', showOrderType);
  function renderItems(payload) {
    const groups = new Map((payload.modifier_groups || []).map(group => [group.id, group]));
    const publishedItems = new Map((payload.menus || []).flatMap(menu => menu.categories || [])
      .flatMap(category => category.items || []).map(item => [item.id, item]));
    rows = Array.from(publishedItems.values(), item => {
      const group = document.createElement('fieldset');
      const title = document.createElement('legend');
      title.textContent = item.name;
      const quantityLabel = document.createElement('label');
      quantityLabel.textContent = labels.quantity + ' ';
      const quantity = document.createElement('input');
      quantity.type = 'number';
      quantity.min = '0';
      quantity.max = '100';
      quantity.value = '0';
      quantityLabel.append(quantity);
      group.append(title, quantityLabel);
      const options = [];
      for (const groupId of item.modifier_group_ids || []) {
        const modifiers = groups.get(groupId);
        if (!modifiers) continue;
        const modifierGroup = document.createElement('fieldset');
        const modifierTitle = document.createElement('legend');
        modifierTitle.textContent = modifiers.name;
        modifierGroup.append(modifierTitle);
        for (const option of modifiers.options || []) {
          const input = document.createElement('input');
          input.type = 'checkbox';
          const label = document.createElement('label');
          label.append(input, ' ' + option.name + ' ');
          modifierGroup.append(label);
          options.push({ id: option.id, input });
        }
        group.append(modifierGroup);
      }
      items.append(group);
      return { id: item.id, quantity, options };
    });
  }

  branch.addEventListener('change', async () => {
    requestController?.abort();
    clearQuote();
    fields.disabled = true;
    fields.hidden = true;
    catalog = undefined;
    slots.replaceChildren();
    type.replaceChildren();
    zone.replaceChildren();
    items.replaceChildren();
    status.textContent = '';
    const url = branch.selectedOptions[0]?.dataset.menu;
    if (!url) return;
    requestController = new AbortController();
    const signal = requestController.signal;
    status.textContent = labels.loading;
    try {
      const response = await fetch(url, { headers: { Accept: 'application/json' }, signal });
      if (!response.ok) throw new Error(labels.error);
      const { data } = await response.json();
      if (signal.aborted) return;
      const availability = data.channel.pre_order;
      const deliveryZones = availability.delivery_zones || [];
      if (!availability.pickup_slots.length && !deliveryZones.length) {
        status.textContent = availability.message || labels.unavailable;
        return;
      }
      if (availability.pickup_slots.length) type.add(new Option(labels.takeaway, 'takeaway'));
      if (deliveryZones.length) {
        type.add(new Option(labels.delivery, 'delivery'));
        zone.add(new Option(labels.choose_zone, ''));
        for (const entry of deliveryZones) zone.add(new Option(entry.name, entry.id));
      }
      for (const slot of availability.pickup_slots) {
        slots.add(new Option(slot.slice(0, 16).replace('T', ' ') + ' (' + slot.slice(-6) + ')', slot));
      }
      catalog = data.catalog;
      renderItems(catalog.payload);
      fields.hidden = false;
      fields.disabled = false;
      showOrderType();
      status.textContent = '';
    } catch {
      if (!signal.aborted) status.textContent = labels.error;
    }
  });

  function orderData() {
    if (!catalog || fields.disabled || !form.reportValidity()) return null;
    const selectedItems = rows.filter(row => Number(row.quantity.value) > 0).map(row => ({
      menu_item_id: row.id,
      quantity: Number(row.quantity.value),
      modifier_option_ids: row.options.filter(option => option.input.checked).map(option => option.id),
    }));
    if (!selectedItems.length) {
      status.textContent = labels.choose_items;
      return null;
    }
    const delivery = type.value === 'delivery';
    return {
      catalog_version: catalog.version,
      order_type: type.value,
      ...(delivery ? { delivery_zone_id: Number(zone.value) } : { scheduled_at: slots.value }),
      payment_method: delivery ? 'cod' : 'pay_at_counter',
      customer: {
        name: document.getElementById('pickup-name').value,
        phone: phone.value || null,
        whatsapp_consent: whatsapp.checked,
        ...(delivery ? { address: address.value } : {}),
      },
      items: selectedItems,
    };
  }

  async function send(url, body) {
    const response = await fetch(url, {
      method: 'POST',
      headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
    });
    const result = await response.json();
    if (!response.ok) {
      const detail = Object.values(result.errors || {}).flat()[0];
      throw Object.assign(new Error(detail || result.message || labels.error), { status: response.status });
    }
    return result.data;
  }

  review.addEventListener('click', async () => {
    const data = orderData();
    if (!data) return;
    clearQuote();
    fields.disabled = true;
    branch.disabled = true;
    status.textContent = labels.loading_price;
    try {
      const result = await send(branch.selectedOptions[0].dataset.quote, data);
      quote = { data: JSON.stringify(data), fingerprint: result.quote_fingerprint };
      const currency = result.currency || '';
      const money = value => Number(value).toLocaleString(document.documentElement.lang, {
        minimumFractionDigits: 2, maximumFractionDigits: 2,
      }) + ' ' + currency;
      subtotal.textContent = [
        labels.subtotal + ' ' + money(result.subtotal),
        labels.tax + ' ' + money(result.tax),
        ...(data.order_type === 'delivery' ? [labels.delivery_fee + ' ' + money(result.delivery_fee)] : []),
        labels.total + ' ' + money(result.total),
      ].join(' · ');
      submit.disabled = false;
      status.textContent = '';
    } catch (error) {
      status.textContent = error.message || labels.error;
    } finally {
      fields.disabled = false;
      branch.disabled = false;
    }
  });

  form.addEventListener('submit', async event => {
    event.preventDefault();
    const data = orderData();
    if (!data || !quote || quote.data !== JSON.stringify(data)) return;
    data.quote_fingerprint = quote.fingerprint;
    const url = branch.selectedOptions[0].dataset.orders;
    const signature = JSON.stringify([url, data]);
    if (pending?.signature !== signature) {
      const key = Array.from(crypto.getRandomValues(new Uint8Array(24)), byte => byte.toString(16).padStart(2, '0')).join('');
      pending = { signature, key };
    }
    fields.disabled = true;
    branch.disabled = true;
    status.textContent = labels.sending;
    try {
      const result = await send(url, { ...data, idempotency_key: pending.key });
      pending = undefined;
      clearQuote();
      status.textContent = labels.confirmed.replace(':reference', result.id);
      for (const row of rows) {
        row.quantity.value = '0';
        for (const option of row.options) option.input.checked = false;
      }
    } catch (error) {
      if (error.status === 409) clearQuote();
      status.textContent = error.message || labels.error;
    } finally {
      fields.disabled = false;
      branch.disabled = false;
    }
  });
})();
