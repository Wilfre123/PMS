
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Local Purchase Orders</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="../../css/purchases.css?v=<?=filemtime('../../css/purchases.css')?>">
    <link rel="stylesheet" href="../../css/demo_card.css?v=<?=filemtime('../../css/demo_card.css')?>">  

</head>
<body>
  <div class="dashboard">
    <div class="header">
    <h1 class="demo-title">Purchases</h1>
      <div class="ph-date" id="ph-date">Loading date...</div>
    </div>

    <div class="tabs">
      <div class="tab active" data-tab="all">All Orders</div>
      <div class="tab" data-tab="preparing">Preparing</div>
      <div class="tab" data-tab="completed">Completed</div>
      <div class="tab" data-tab="cancelled">Cancelled</div>
    </div>

    <div class="order-list">
      <!-- Preparing Order -->
      <div class="order-card" data-tab="preparing">
        <div class="order-header">
          <div>
            <div class="order-id">Order #LO-2025-001</div>
            <div class="order-time">Today · 10:30 AM</div>
          </div>
          <div class="order-status status-preparing">Preparing</div>
        </div>
        
        <div class="order-details">
          <div class="customer-info">
            <div class="customer-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="customer-name">Maria Santos</div>
              <div class="customer-contact">Walk-in Customer</div>
            </div>
          </div>
          
          <div class="order-items">
            <div class="item">
              <div>
                <div class="item-name">Chicken Adobo Meal</div>
                <div class="item-qty">Quantity: 2</div>
              </div>
              <div class="item-price">₱180</div>
            </div>
            <div class="item">
              <div>
                <div class="item-name">Halo-Halo Special</div>
                <div class="item-qty">Quantity: 1</div>
              </div>
              <div class="item-price">₱120</div>
            </div>
          </div>
          
          <div class="order-total">
            <div class="total-amount">Total: ₱480</div>
          </div>
        </div>
      </div>

      <!-- Completed Order -->
      <div class="order-card" data-tab="completed" style="display: none;">
        <div class="order-header">
          <div>
            <div class="order-id">Order #LO-2025-002</div>
            <div class="order-time">Today · 9:15 AM</div>
          </div>
          <div class="order-status status-completed">Completed</div>
        </div>
        
        <div class="order-details">
          <div class="customer-info">
            <div class="customer-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="customer-name">Juan Dela Cruz</div>
              <div class="customer-contact">Table 5</div>
            </div>
          </div>
          
          <div class="order-items">
            <div class="item">
              <div>
                <div class="item-name">Beef Tapa Meal</div>
                <div class="item-qty">Quantity: 1</div>
              </div>
              <div class="item-price">₱150</div>
            </div>
            <div class="item">
              <div>
                <div class="item-name">Iced Tea</div>
                <div class="item-qty">Quantity: 2</div>
              </div>
              <div class="item-price">₱60</div>
            </div>
          </div>
          
          <div class="order-total">
            <div class="total-amount">Total: ₱270</div>
          </div>
        </div>
      </div>

      <!-- Cancelled Order -->
      <div class="order-card" data-tab="cancelled" style="display: none;">
        <div class="order-header">
          <div>
            <div class="order-id">Order #LO-2025-003</div>
            <div class="order-time">Today · 8:45 AM</div>
          </div>
          <div class="order-status status-cancelled">Cancelled</div>
        </div>
        
        <div class="order-details">
          <div class="customer-info">
            <div class="customer-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="customer-name">Robert Lim</div>
              <div class="customer-contact">Walk-in Customer</div>
            </div>
          </div>
          
          <div class="order-items">
            <div class="item">
              <div>
                <div class="item-name">Pork Sinigang Meal</div>
                <div class="item-qty">Quantity: 1</div>
              </div>
              <div class="item-price">₱160</div>
            </div>
          </div>
          
          <div class="order-total">
            <div class="total-amount">Total: ₱160</div>
          </div>
          <div style="margin-top: 10px; font-size: 13px; color: #ef4444;">
            <i class="fas fa-info-circle"></i> Cancelled: Customer changed mind
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>


  </script>
    <script src="../../js/purchases.js?v=<?=filemtime('../../js/purchases.js')?>"></script>
</body>
</html>


</body>
</html>