let items = [];

function addItem() {
    const select = document.getElementById("productSelect");
    const id = select.value;
    if (!id) return alert("Seleccione un producto");

    const opt = select.options[select.selectedIndex];

    const name = opt.dataset.name;
    const price = parseFloat(opt.dataset.price);

    let rawTax = opt.dataset.tax;
    rawTax = rawTax.replace("%","");
    const taxRate = parseFloat(rawTax) / 100;

    const quantity = parseFloat(prompt("Ingrese cantidad:", 1));
    if (!quantity || quantity <= 0) return;

    const lineTotal = (price * quantity) * (1 + taxRate);

    items.push({
        product_id: id,
        name: name,
        unit_cost: price,
        tax_rate: taxRate,
        quantity: quantity,
        line_total: lineTotal
    });

    renderTable();
    calculateTotals();
}

function removeItem(index) {
    items.splice(index, 1);
    renderTable();
    calculateTotals();
}

function renderTable() {
    const tbody = document.querySelector("#itemsTable tbody");
    tbody.innerHTML = "";

    items.forEach((it, index) => {
        tbody.innerHTML += `
            <tr>
                <td>${it.name}</td>
                <td>${it.quantity}</td>
                <td>${it.unit_cost}</td>
                <td>${(it.tax_rate * 100).toFixed(0)}%</td>
                <td>${it.line_total.toFixed(2)}</td>
                <td><button onclick="removeItem(${index})">X</button></td>
            </tr>
        `;
    });

    document.getElementById("itemsInput").value = JSON.stringify(items);
}

function calculateTotals() {
    let subtotal = 0;
    let tax_total = 0;

    items.forEach(it => {
        const base = it.unit_cost * it.quantity;
        subtotal += base;
        tax_total += base * it.tax_rate;
    });

    document.getElementById("subtotal").value = subtotal.toFixed(2);
    document.getElementById("tax_total").value = tax_total.toFixed(2);
    document.getElementById("total").value = (subtotal + tax_total).toFixed(2);
}

document.getElementById("purchaseForm").addEventListener("submit", () => {
    document.getElementById("itemsInput").value = JSON.stringify(items);
});
