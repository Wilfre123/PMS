
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product History Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="../../css/history.css?v=<?=filemtime('../../css/history.css')?>"> 
      <link rel="stylesheet" href="../../css/demo_card.css?v=<?=filemtime('../../css/demo_card.css')?>"> 
</head>
<body>
  <div class="dashboard">
    <div class="header">
      <h1 class="demo-title">Product History</h1>
      <div class="date" id="ph-date">Loading date...</div>
    </div>

    <div class="tabs">
      <div class="tab active" data-tab="today">Today</div>
      <div class="tab" data-tab="week">This Week</div>
      <div class="tab" data-tab="month">This Month</div>
      <div class="tab" data-tab="all">All</div>
    </div>

    <div class="history-list" id="history-content">
      <!-- Today's content (default) -->
      <div class="history-card" data-tab="today">
        <div class="card-header">
          <div class="card-icon" style="background: var(--gradient);">
            <i class="fas fa-box"></i>
          </div>
          <div class="card-title">New Product Added</div>
          <div class="card-time">10:30 AM</div>
        </div>
        <div class="card-details">
          <div class="product-info">
            <div class="product-item">
              <span class="product-label">Product Name</span>
              <span class="product-value">iPhone 15 Pro</span>
            </div>
            <div class="product-item">
              <span class="product-label">Category</span>
              <span class="product-value">Electronics</span>
            </div>
            <div class="product-item">
              <span class="product-label">Quantity</span>
              <span class="product-value">5</span>
            </div>
            <div class="product-item">
              <span class="product-label">Price</span>
              <span class="product-value price">₱65,990</span>
            </div>
          </div>
        </div>
      </div>

      <div class="history-card" data-tab="today">
        <div class="card-header">
          <div class="card-icon" style="background: var(--gradient);">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="card-title">Order Completed</div>
          <div class="card-time">9:15 AM</div>
        </div>
        <div class="card-details">
          <div class="product-info">
            <div class="product-item">
              <span class="product-label">Product Name</span>
              <span class="product-value">Air Jordan 1</span>
            </div>
            <div class="product-item">
              <span class="product-label">Category</span>
              <span class="product-value">Footwear</span>
            </div>
            <div class="product-item">
              <span class="product-label">Quantity</span>
              <span class="product-value">2</span>
            </div>
            <div class="product-item">
              <span class="product-label">Price</span>
              <span class="product-value price">₱8,500</span>
            </div>
          </div>
        </div>
      </div>

      <!-- This Week content -->
      <div class="history-card" data-tab="week" style="display: none;">
        <div class="card-header">
          <div class="card-icon" style="background: var(--gradient);">
            <i class="fas fa-tag"></i>
          </div>
          <div class="card-title">Discount Applied</div>
          <div class="card-time">Aug 7, 2025</div>
        </div>
        <div class="card-details">
          <div class="product-info">
            <div class="product-item">
              <span class="product-label">Product Name</span>
              <span class="product-value">Samsung Galaxy S24</span>
            </div>
            <div class="product-item">
              <span class="product-label">Category</span>
              <span class="product-value">Electronics</span>
            </div>
            <div class="product-item">
              <span class="product-label">Quantity</span>
              <span class="product-value">3</span>
            </div>
            <div class="product-item">
              <span class="product-label">Price</span>
              <span class="product-value price">₱52,999</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="stats">
      <div class="stat-card">
        <div class="stat-title">Today's Revenue</div>
        <div class="stat-value">₱12,890.00</div>
      </div>
      <div class="stat-card">
        <div class="stat-title">This Week's Orders</div>
        <div class="stat-value">24</div>
      </div>
      <div class="stat-card">
        <div class="stat-title">This Month's Growth</div>
        <div class="stat-value">+18%</div>
      </div>
    </div>
  </div>

 <script src="../../js/history.js?v=<?=filemtime('../../js/history.js')?>"></script>
</body>
</html>

    



</body>
</html>