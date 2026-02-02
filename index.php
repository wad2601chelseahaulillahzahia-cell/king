<?php
$host = "localhost"; $user = "root"; $pass = "5november20061105"; $db = "king_store";
$conn = mysqli_connect($host, $user, $pass, $db);

// API: Clear Chat
if (isset($_POST['action']) && $_POST['action'] == 'clear_chat') {
    mysqli_query($conn, "TRUNCATE TABLE offers");
    echo json_encode(["status" => "cleared"]);
    exit;
}

// API: Handle Request
if (isset($_POST['action']) && $_POST['action'] == 'buyer_request') {
    header('Content-Type: application/json');
    $item = mysqli_real_escape_string($conn, $_POST['item_name']);
    mysqli_query($conn, "INSERT INTO offers (seller_name, item_name, price, category) VALUES ('KING', '$item', 0, 'request')");

    $search = "%$item%";
    $query = "SELECT * FROM sellers_products WHERE item_name LIKE '$search' ORDER BY price ASC LIMIT 3";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $s_name = $row['shop_name'];
        $i_name = $row['item_name'];
        $s_price = $row['price'];
        mysqli_query($conn, "INSERT INTO offers (seller_name, item_name, price, category) VALUES ('$s_name', '$i_name', $s_price, 'offer')");
    }
    echo json_encode(["status" => "success"]); exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'fetch_all') {
    header('Content-Type: application/json');
    $res = mysqli_query($conn, "SELECT * FROM offers ORDER BY created_at DESC LIMIT 30");
    $data = []; while($row = mysqli_fetch_assoc($res)) { $data[] = $row; }
    echo json_encode($data); exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KING STORE - Pro Auto-Tender</title>
    <style>
        :root { --royal: #764ba2; --king: #ffd166; --accent: #06d6a0; --danger: #ef476f; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f2f5; display: flex; justify-content: center; height: 100vh; padding: 10px; }
        
        .app { width: 100%; max-width: 500px; background: white; display: flex; flex-direction: column; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); position: relative; }
        .header { background: var(--royal); color: white; padding: 15px; text-align: center; position: relative; }
        .clear-btn { position: absolute; right: 15px; top: 15px; background: rgba(255,255,255,0.2); border: none; color: white; padding: 8px; border-radius: 8px; cursor: pointer; font-size: 0.7em; }
        .clear-btn:hover { background: var(--danger); }
        
        #chat { flex: 1; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; gap: 12px; background: #f8f9fa; }
        
        .bubble { padding: 12px; border-radius: 15px; max-width: 85%; animation: slideUp 0.3s ease; }
        .req { background: var(--royal); color: white; align-self: flex-start; border-bottom-left-radius: 2px; }
        .off { background: white; align-self: flex-end; border: 2px solid var(--king); width: 90%; border-bottom-right-radius: 2px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }

        .counter { display: flex; align-items: center; gap: 15px; margin: 10px 0; background: #f0f0f0; padding: 5px 15px; border-radius: 20px; width: fit-content; }
        .c-btn { background: var(--royal); color: white; border: none; width: 25px; height: 25px; border-radius: 50%; cursor: pointer; font-weight: bold; }
        
        .controls { padding: 15px; background: white; border-top: 1px solid #eee; }
        .quick-actions { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 10px; margin-bottom: 10px; scrollbar-width: none; }
        .q-btn { white-space: nowrap; padding: 8px 15px; border: 1px solid var(--royal); border-radius: 20px; background: transparent; color: var(--royal); font-size: 0.8em; cursor: pointer; font-weight: bold; }
        
        .input-box { display: flex; gap: 10px; }
        input { flex: 1; padding: 12px 20px; border-radius: 25px; border: 1px solid #ddd; outline: none; }
        .send-btn { background: var(--royal); color: white; border: none; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; font-size: 1.2em; }

        .buy-btn { width: 100%; padding: 10px; background: var(--accent); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="app">
    <div class="header">
        <h3>👑 KING STORE</h3>
        <button class="clear-btn" onclick="clearChat()">🗑️ Clear</button>
    </div>

    <div id="chat"></div>

    <div class="controls">
        <div class="quick-actions">
            <button class="q-btn" onclick="sendReq('Nasi Padang')">🍱 Nasi Padang</button>
            <button class="q-btn" onclick="sendReq('Kopi Susu')">☕ Kopi Susu</button>
            <button class="q-btn" onclick="sendReq('Burger XL')">🍔 Burger XL</button>
            <button class="q-btn" onclick="sendReq('Cheese Cake')">🍰 Cheese Cake</button>
            <button class="q-btn" onclick="sendReq('Pizza Hut')">🍕 Pizza Hut</button>
        </div>

        <div class="input-box">
            <input type="text" id="manualInput" placeholder="Ketik apa yang kamu mau...">
            <button class="send-btn" onclick="handleManual()">➔</button>
        </div>
    </div>
</div>

<script>
    let seenIds = new Set();

    function clearChat() {
        if(confirm("Hapus semua riwayat chat?")) {
            let fd = new FormData(); fd.append('action', 'clear_chat');
            fetch('', { method: 'POST', body: fd }).then(() => {
                document.getElementById('chat').innerHTML = '';
                seenIds.clear();
            });
        }
    }

    function handleManual() {
        const val = document.getElementById('manualInput').value;
        if(val) { sendReq(val); document.getElementById('manualInput').value = ''; }
    }

    function sendReq(item) {
        let fd = new FormData(); fd.append('action', 'buyer_request'); fd.append('item_name', item);
        fetch('', { method: 'POST', body: fd });
    }

    function fetchChat() {
        fetch('?action=fetch_all').then(res => res.json()).then(data => {
            const chat = document.getElementById('chat');
            // Jika data di server kosong (setelah clear), kosongkan tampilan
            if(data.length === 0) { chat.innerHTML = ''; seenIds.clear(); return; }

            data.reverse().forEach(row => {
                if (!seenIds.has(row.id)) {
                    if (row.category === 'request') {
                        chat.insertAdjacentHTML('beforeend', `<div class="bubble req">King: Mau <b>${row.item_name}</b></div>`);
                    } else {
                        renderOffer(row);
                    }
                    seenIds.add(row.id);
                    chat.scrollTop = chat.scrollHeight;
                }
            });
        });
    }

    function renderOffer(row) {
        const html = `
            <div class="bubble off">
                <small style="color:#888">🏪 ${row.seller_name}</small><br>
                <b>${row.item_name}</b>
                <div style="color:var(--royal); font-size:1.2em; font-weight:bold; margin-top:5px;">
                    Rp ${parseInt(row.price).toLocaleString()}
                </div>
                <div class="counter">
                    <button class="c-btn" onclick="updateQty(${row.id}, -1, ${row.price})">−</button>
                    <span id="qty-${row.id}" style="font-weight:bold">1</span>
                    <button class="c-btn" onclick="updateQty(${row.id}, 1, ${row.price})">+</button>
                </div>
                <button class="buy-btn" id="btn-${row.id}" onclick="alert('Order terkirim!')">
                    ORDER (Total: Rp ${parseInt(row.price).toLocaleString()})
                </button>
            </div>
        `;
        document.getElementById('chat').insertAdjacentHTML('beforeend', html);
    }

    function updateQty(id, delta, unitPrice) {
        const qtyEl = document.getElementById(`qty-${id}`);
        const btnEl = document.getElementById(`btn-${id}`);
        let qty = Math.max(1, parseInt(qtyEl.innerText) + delta);
        qtyEl.innerText = qty;
        btnEl.innerText = `ORDER (Total: Rp ${(qty * unitPrice).toLocaleString()})`;
    }

    document.getElementById('manualInput').addEventListener('keypress', (e) => { if(e.key === 'Enter') handleManual(); });

    setInterval(fetchChat, 2000);
    fetchChat();
</script>
</body>
</html>