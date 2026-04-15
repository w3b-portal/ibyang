<?php
$file = 'price.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    if (file_put_contents($file, $json)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    exit;
}

$initial_data = file_exists($file) ? file_get_contents($file) : '[]';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tindahan ni Ibyang</title>
    <link rel="icon" type="image/png" href="store.png">
    <style>
        :root {
            --brand: #6366f1;
            --brand-hover: #4f46e5;
            --bg-dark: rgba(15, 23, 42, 0.9);
            --surface: #1e293b;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --success: #10b981;
            --danger: #ef4444;
            --border: rgba(255, 255, 255, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', system-ui, sans-serif; }
        body { color: var(--text-main); min-height: 100vh; padding-bottom: 50px; overflow-x: hidden; }

        .slideshow { position: fixed; inset: 0; z-index: -1; list-style: none; background: #000; }
        .slideshow li {
            position: absolute; width: 100%; height: 100%;
            background-size: cover; background-position: center;
            opacity: 0; animation: imageAnimation 30s linear infinite;
        }
        .slideshow li:nth-child(1) { background-image: url('img1.jpg'); animation-delay: 0s; }
        .slideshow li:nth-child(2) { background-image: url('img2.jpg'); animation-delay: 6s; }
        .slideshow li:nth-child(3) { background-image: url('img3.jpg'); animation-delay: 12s; }
        .slideshow li:nth-child(4) { background-image: url('img4.jpg'); animation-delay: 18s; }
        .slideshow li:nth-child(5) { background-image: url('img5.jpg'); animation-delay: 24s; }

        @keyframes imageAnimation {
            0% { opacity: 0; } 8% { opacity: 1; } 20% { opacity: 1; } 28% { opacity: 0; } 100% { opacity: 0; }
        }

        .container {
            max-width: 900px; margin: 40px auto; padding: 30px;
            background: var(--bg-dark); border-radius: 24px;
            backdrop-filter: blur(10px); border: 1px solid var(--border);
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .logo h1 { font-size: 1.5rem; letter-spacing: -1px; }
        .logo span { color: var(--brand); }

        .btn {
            padding: 10px 18px; border-radius: 10px; border: none;
            cursor: pointer; font-weight: 600; font-size: 0.9rem; transition: 0.2s;
        }
        .btn-primary { background: var(--brand); color: white; }
        .btn-secondary { background: var(--surface); color: white; border: 1px solid var(--border); }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }

        /* Search Bar Wrapper */
        .search-wrapper { position: relative; margin-bottom: 15px; }
        #search-bar {
            width: 100%; padding: 12px; padding-right: 40px; 
            background: var(--surface); border: 1px solid var(--border); 
            border-radius: 10px; color: white;
        }
        #clear-search {
            position: absolute; right: 12px; top: 50%; 
            transform: translateY(-50%); color: var(--text-dim);
            cursor: pointer; display: none; font-weight: bold; font-size: 1.2rem;
        }

        #inventory-section { display: none; margin-top: 20px; }
        .product-name { text-transform: capitalize; font-weight: 600; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { padding: 12px; color: var(--text-dim); font-size: 0.8rem; text-align: left; border-bottom: 1px solid var(--border); }
        td { padding: 15px 12px; border-bottom: 1px solid var(--border); font-size: 0.95rem; }
        .price-tag { color: var(--success); font-weight: bold; font-family: monospace; }

        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.85);
            display: none; justify-content: center; align-items: center; z-index: 1000;
        }
        .modal-card {
            background: var(--surface); width: 100%; max-width: 350px;
            padding: 25px; border-radius: 20px; border: 1px solid var(--border); text-align: center;
        }
        .modal-card label { display: block; text-align: left; font-size: 0.75rem; color: var(--text-dim); margin-bottom: 5px; margin-left: 5px; }
        .modal-card input {
            width: 100%; padding: 12px; margin-bottom: 15px;
            background: #0f172a; border: 1px solid var(--border);
            border-radius: 8px; color: white; text-align: center;
        }
    </style>
</head>
<body>

<ul class="slideshow"><li></li><li></li><li></li><li></li><li></li></ul>

<div class="container">
    <header>
        <div class="logo"><h1>Tindahan ni<span> Ibyang</span></h1></div>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-secondary" onclick="toggleInventory()">View Item List</button>
            <button class="btn btn-primary" onclick="openModal('addModal')">+ Add</button>
        </div>
    </header>

    <div id="inventory-section">
        <div class="search-wrapper">
            <input type="text" id="search-bar" placeholder="Search products..." onkeyup="searchItems(this.value)">
            <span id="clear-search" onclick="clearSearch()">&times;</span>
        </div>
        <table>
            <thead><tr><th>PRODUCT</th><th>PRICE</th><th style="text-align: right;">ACTIONS</th></tr></thead>
            <tbody id="product-list"></tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal-card">
        <h3>New Product</h3>
        <input type="text" id="p-name" placeholder="Item Name">
        <input type="number" id="p-price" placeholder="Price (PHP)">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <button class="btn btn-primary" onclick="handleAdd()">Save</button>
            <button class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-card">
        <h3>Edit Item</h3>
        <label>Item Name</label>
        <input type="text" id="edit-name-input">
        <label>Price (PHP)</label>
        <input type="number" id="edit-price-input">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <button class="btn btn-primary" onclick="confirmEdit()">Update</button>
            <button class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="authModal">
    <div class="modal-card">
        <h3>Security Check</h3>
        <p style="color: var(--text-dim); font-size: 0.8rem; margin-bottom: 15px;">Enter Admin PIN</p>
        <input type="password" id="admin-pin" placeholder="••••" onkeypress="if(event.key==='Enter') verifyAction()">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <button class="btn btn-primary" onclick="verifyAction()">Verify</button>
            <button class="btn btn-secondary" onclick="closeModal('authModal')">Back</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="alertModal">
    <div class="modal-card">
        <h3 id="alert-title"></h3>
        <p id="alert-msg" style="margin-bottom: 20px; color: var(--text-dim);"></p>
        <button class="btn btn-primary" style="width: 100%" onclick="closeModal('alertModal')">OK</button>
    </div>
</div>

<script>
    let products = <?php echo $initial_data; ?>;
    let pendingAction = null;

    function render(data = products) {
        const list = document.getElementById('product-list');
        list.innerHTML = '';
        data.forEach((p) => {
            list.innerHTML += `
                <tr>
                    <td class="product-name">${p.name}</td>
                    <td><span class="price-tag">${parseFloat(p.price).toFixed(2)}</span></td>
                    <td style="text-align: right;">
                        <button class="btn" style="background:none; color:var(--text-dim)" onclick="requestEdit('${p.id}')">✏️</button>
                        <button class="btn" style="background:none; color:var(--text-dim)" onclick="requestDelete('${p.id}')">🗑️</button>
                    </td>
                </tr>
            `;
        });
    }

    async function sync() {
        try {
            const response = await fetch('index.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(products)
            });
            const result = await response.json();
            if(result.status === 'success') render();
        } catch (error) {
            console.error("Save failed:", error);
        }
    }

    function handleAdd() {
        const nameInput = document.getElementById('p-name').value.trim();
        const price = document.getElementById('p-price').value;
        if(!nameInput || !price) return customAlert("Empty Fields", "Fill all fields.");
        if(products.some(p => p.name.toLowerCase() === nameInput.toLowerCase())) return customAlert("Duplicate", "Item already exists.");

        products.push({ id: String(Date.now()), name: nameInput, price: parseFloat(price) });
        sync();
        closeModal('addModal');
        document.getElementById('p-name').value = '';
        document.getElementById('p-price').value = '';
    }

    function requestEdit(id) {
        const item = products.find(p => String(p.id) === String(id));
        if(!item) return;
        pendingAction = { type: 'EDIT', id: id };
        document.getElementById('edit-name-input').value = item.name;
        document.getElementById('edit-price-input').value = item.price;
        openModal('editModal');
    }

    function confirmEdit() {
        const newName = document.getElementById('edit-name-input').value.trim();
        const newPrice = document.getElementById('edit-price-input').value;
        
        if(!newName || !newPrice) return customAlert("Error", "Fields cannot be empty.");

        const isDuplicate = products.some(p => 
            String(p.id) !== String(pendingAction.id) && p.name.toLowerCase() === newName.toLowerCase()
        );

        if(isDuplicate) return customAlert("Duplicate", "Another item already has this name.");

        pendingAction.newName = newName;
        pendingAction.newValue = newPrice;
        
        closeModal('editModal');
        openModal('authModal');
    }

    function requestDelete(id) {
        pendingAction = { type: 'DELETE', id: id };
        openModal('authModal');
    }

    function verifyAction() {
        if(document.getElementById('admin-pin').value === '0605') {
            const targetIdx = products.findIndex(p => String(p.id) === String(pendingAction.id));
            
            if(targetIdx !== -1) {
                if(pendingAction.type === 'DELETE') products.splice(targetIdx, 1);
                if(pendingAction.type === 'EDIT') {
                    products[targetIdx].name = pendingAction.newName;
                    products[targetIdx].price = parseFloat(pendingAction.newValue);
                }
                sync();
            }
            closeModal('authModal');
            document.getElementById('admin-pin').value = '';
        } else {
            customAlert("Error", "Invalid PIN");
        }
    }

    function toggleInventory() {
        const section = document.getElementById('inventory-section');
        const isOpening = section.style.display !== 'block';
        section.style.display = isOpening ? 'block' : 'none';
        
        if(isOpening) {
            render();
            setTimeout(() => document.getElementById('search-bar').focus(), 100);
        }
    }

    function searchItems(val) {
        const clearBtn = document.getElementById('clear-search');
        clearBtn.style.display = val.length > 0 ? 'block' : 'none';
        
        const filtered = products.filter(p => p.name.toLowerCase().includes(val.toLowerCase()));
        render(filtered);
    }

    function clearSearch() {
        const bar = document.getElementById('search-bar');
        bar.value = '';
        searchItems('');
        bar.focus();
    }

    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
        if(id === 'addModal') setTimeout(() => document.getElementById('p-name').focus(), 100);
        if(id === 'editModal') setTimeout(() => document.getElementById('edit-name-input').focus(), 100);
        if(id === 'authModal') setTimeout(() => document.getElementById('admin-pin').focus(), 100);
    }

    function closeModal(id) { document.getElementById(id).style.display = 'none'; }

    function customAlert(title, msg) {
        document.getElementById('alert-title').innerText = title;
        document.getElementById('alert-msg').innerText = msg;
        openModal('alertModal');
    }

    render();
</script>
</body>
</html>
