// View Switching Logic
function switchView(viewId) {
    // Buttons
    document.querySelectorAll('.menu-item').forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('onclick').includes(viewId)) {
            item.classList.add('active');
        }
    });

    // Content
    document.querySelectorAll('.view-section').forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(viewId).classList.add('active');

    // Update Title
    const titles = {
        'overview': 'نظرة عامة',
        'products': 'المنتجات والمخزون',
        'orders': 'إدارة الطلبات',
        'marketing': 'التسوق والعروض',
        'customers': 'العملاء'
    };
    document.getElementById('page-title').innerText = titles[viewId] || 'لوحة التحكم';
}

// Initialize Dashboard
document.addEventListener('DOMContentLoaded', () => {
    updateOverview();
    renderProductTable();
    initChart();
});

function updateOverview() {
    const products = window.StoreDB.getAllProducts();
    const lowStock = products.filter(p => p.stock < 10).length;

    // Update KPI Cards (DOM ID must exist or be added in HTML)
    // For now, we console log or assume IDs will be added in HTML update next.
    // We will focus on rendering the Table first as requested.
}

// Render Products Table
function renderProductTable() {
    const tbody = document.querySelector('#products tbody');
    if (!tbody) return;

    const products = window.StoreDB.getAllProducts();
    tbody.innerHTML = '';

    products.forEach(p => {
        const stockStatus = p.stock < 5 ?
            `<span class="status-badge status-danger">ينفذ قريباً</span>` :
            `<span class="status-badge status-success">نشط</span>`;

        const row = `
            <tr>
                <td><i class="${p.imageIcon} text-accent"></i> ${p.name}</td>
                <td>$${p.price}</td>
                <td><span style="font-weight: 700; color: ${p.stock < 10 ? 'var(--danger)' : 'var(--success)'}">${p.stock}</span></td>
                <td>${stockStatus}</td>
                <td>
                    <button class="btn" style="padding: 5px 10px; color: var(--danger);" onclick="deleteProduct(${p.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `;
        tbody.innerHTML += row;
    });
}

// Delete Product
window.deleteProduct = function (id) {
    if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
        window.StoreDB.deleteProduct(id);
        renderProductTable();
        updateOverview();
    }
}

// Chart.js Configuration
function initChart() {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0, 122, 255, 0.5)');
    gradient.addColorStop(1, 'rgba(0, 122, 255, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'],
            datasets: [{
                label: 'المبيعات ($)',
                data: [1200, 1900, 300, 500, 2000, 3000, 1245],
                borderColor: '#007AFF',
                backgroundColor: gradient,
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#007AFF',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
            }
        }
    });
}
