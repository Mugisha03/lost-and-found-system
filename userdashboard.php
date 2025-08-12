<?php 
require 'auth.php';
require 'database.php';

$user_id = $_SESSION['user_id']; // Make sure user_id is in session

// ✅ Get all approved items that the current user has NOT claimed
$stmt = $conn->prepare("
    SELECT * FROM found_items 
    WHERE status = 'approved' 
      AND id NOT IN (
          SELECT item_id FROM claim_items WHERE user_id = ?
      ) 
    ORDER BY date_found DESC
");

$stmt->bind_param("i", $user_id); // bind user ID
$stmt->execute();
$result = $stmt->get_result();
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
       :root {
    --primary-color: #366388;
    --secondary-color: #2c3e50;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --white: #fff;
    --error-color: #e74c3c;
    --success-color: #27ae60;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: var(--light-bg);
    color: var(--text-color);
    margin: 0;
    padding: 0;
}

header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background-color: var(--white);
    padding: 1rem 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}

nav {
    display: flex;
    gap: 2rem;
}

nav a {
    color: var(--text-color);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

nav a:hover,
nav a.active {
    color: var(--primary-color);
    font-weight: bold;
}

.login-btn {
    padding: 0.5rem 1rem;
    background-color: var(--primary-color);
    color: var(--white);
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.3s;
    border: none;
    font-size: 1rem;
}

.login-btn:hover {
    background-color: var(--secondary-color);
}

.dashboard {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    padding: 6rem 5% 2rem;
    text-align: center;
    margin-bottom: 0;
}

.dashboard h2 {
    font-size: 2.2rem;
    margin-bottom: 1.2rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.search-container {
    position: relative;
    width: 100%;
    max-width: 500px;
    margin: 0 auto;
}

.search-bar {
    width: 100%;
    padding: 1rem 1.2rem 1rem 2.8rem;
    font-size: 1rem;
    border: none;
    border-radius: 30px;
    background-color: rgba(255,255,255,0.15);
    color: var(--white);
    box-shadow: 0 2px 8px rgba(54,99,136,0.05);
    transition: background 0.3s, color 0.3s;
}

.search-bar::placeholder {
    color: rgba(255,255,255,0.7);
}

.search-bar:focus {
    background: var(--white);
    color: var(--primary-color);
    outline: none;
}

.search-bar:focus::placeholder {
    color: #aaa;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--white);
    font-size: 1.2rem;
    pointer-events: none;
}

.search-bar:focus + .search-icon {
    color: var(--primary-color);
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
    padding: 2rem 5%;
    margin-top: 0;
}

.item-card {
    background: var(--white);
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(54, 99, 136, 0.10);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
    opacity: 1;
    transform: scale(1);
}

.item-card:hover {
    transform: translateY(-5px) scale(1.01);
    box-shadow: 0 8px 24px rgba(54, 99, 136, 0.18);
}

.item-image {
    width: 100%;
    height: 200px;
    object-fit: contain;
    background: #f8fafc;
    border-bottom: 1px solid #f0f0f0;
    display: block;
}

.item-content {
    padding: 1.2rem 1.2rem 1.5rem 1.2rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.item-name {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
    color: var(--primary-color);
}

.item-description {
    color: #666;
    margin-bottom: 1.2rem;
    line-height: 1.5;
    min-height: 48px;
}

.item-info {
    color: var(--error-color);
    font-weight: 600;
    margin-bottom: 0.7rem;
}

.claim-btn {
    display: inline-block;
    background-color: var(--primary-color); /* Same as dashboard and Log Out */
    color: white;
    padding: 0.7rem 0;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s;
    border: none;
    cursor: pointer;
    width: 100%;
    text-align: center;
    font-size: 1rem;
    margin-top: auto;
}

.claim-btn:hover {
    background-color: var(--secondary-color); /* Same as Log Out hover */
}

.fade-in {
    animation: fadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.fade-out {
    animation: fadeOut 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

@keyframes fadeIn {
    0% { opacity: 0; transform: scale(0.95) translateY(10px);}
    100% { opacity: 1; transform: scale(1) translateY(0);}
}

@keyframes fadeOut {
    0% { opacity: 1; transform: scale(1) translateY(0);}
    100% { opacity: 0; transform: scale(0.95) translateY(10px);}
}

.no-items {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
    background: var(--white);
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    animation: fadeIn 0.4s ease-out;
}

.no-items i {
    font-size: 48px;
    color: #ccc;
    margin-bottom: 20px;
}

.no-items h3 {
    color: #333;
    margin-bottom: 10px;
}

.no-items p {
    color: #666;
}

/* Responsive Design */
@media (max-width: 900px) {
    .dashboard {
        padding: 5rem 3% 1.5rem;
    }
    .items-grid {
        padding: 1.5rem 3%;
        gap: 1.2rem;
    }
}

@media (max-width: 600px) {
    header {
        flex-direction: column;
        align-items: flex-start;
        padding: 0.7rem 3%;
    }
    nav {
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        display: none;
        background: var(--white);
        position: absolute;
        top: 60px;
        left: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 1rem 0;
    }
    nav.active {
        display: flex;
    }
    .dashboard {
        padding: 4rem 2% 1rem;
    }
    .items-grid {
        padding: 1rem 2%;
        grid-template-columns: 1fr;
    }
}
    </style>
</head>
<body>
    <header>
        <div class="logo">MKU Lost and Found</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'userdashboard.php' : 'login.php'; ?>">Dashboard</a>
            <a href="my_claims.php">My Claims</a>
        </nav>

        <button class="mobile-menu-btn" style="display:none;background:none;border:none;font-size:1.5rem;color:var(--primary-color);cursor:pointer;">
    <i class="fas fa-bars"></i>
       </button>


        <a href="logout.php" class="login-btn">Log Out</a>
    </header>

    <div class="dashboard">
        <h2>Welcome to MKU Dashboard</h2>
        <div class="search-container">
            <input type="text" id="searchInput" class="search-bar" placeholder="🔎 Search for lost or found items...">
            <i class="fas fa-search search-icon"></i>
        </div>
    </div>

    <div class="items-grid" id="itemsGrid">
        <?php while ($row = $result->fetch_assoc()): ?>
             
             <?php 
              // ✅ Check if this item has already been approved
        $item_id = $row['id'];
        
        // Count how many claims exist for this item
$claim_count_stmt = $conn->prepare("SELECT COUNT(*) AS total_claims FROM claim_items WHERE item_id = ?");
$claim_count_stmt->bind_param("i", $item_id);
$claim_count_stmt->execute();
$claim_count_result = $claim_count_stmt->get_result();
$claim_data = $claim_count_result->fetch_assoc();
$claim_count_stmt->close();

$total_claims = (int)$claim_data['total_claims'];
              ?>

           <div class="item-card" 
         data-item-name="<?= htmlspecialchars($row['item_name']) ?>"
         data-item-description="<?= htmlspecialchars($row['description']) ?>">
         
        <img src="<?= htmlspecialchars($row['photo']) ?>" alt="Item Photo" class="item-image">
        
        <div class="item-content">
            <h3 class="item-name"><?= htmlspecialchars($row['item_name']) ?></h3>
            <p class="item-description"><?= htmlspecialchars($row['description']) ?></p>

                        <?php if ($total_claims >= 2): ?>
                <p class="item-info" style="color: red; font-weight: bold;">
                    🛑 This item has received multiple claims. Please visit the office for clarification.
                </p>
            <?php elseif ($total_claims == 1): ?>
                <p class="item-info" style="color: #366388; font-weight: bold;">
                    ⚠️ This item has already been claimed. If you believe it's yours, you may still appeal.
                </p>
                <a href="claim.php?item_id=<?= urlencode($row['id']) ?>"
                   class="claim-btn"
                   onclick="return confirm('This item is already claimed. Are you sure you want to appeal?');">
                    Appeal Claim
                </a>
            <?php else: ?>
                <a href="claim.php?item_id=<?= urlencode($row['id']) ?>"
                   class="claim-btn"
                   onclick="return confirm('Are you sure you want to claim this item?');">
                    Claim Item
                </a>
            <?php endif; ?>
        </div>
    </div>
        <?php endwhile; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const itemsGrid = document.getElementById('itemsGrid');
            const itemCards = document.querySelectorAll('.item-card');
            let searchTimeout;

            searchInput.addEventListener('input', function (e) {
                clearTimeout(searchTimeout);
                const searchTerm = e.target.value.toLowerCase().trim();
                
                searchTimeout = setTimeout(() => {
                    let hasVisibleItems = false;
                    let visibleCount = 0;

                    itemCards.forEach((card, index) => {
                        const itemName = card.dataset.itemName.toLowerCase();
                        const itemDescription = card.dataset.itemDescription.toLowerCase();
                        const delay = index * 50; // Stagger the animations

                        if (itemName.includes(searchTerm) || itemDescription.includes(searchTerm)) {
                            setTimeout(() => {
                                card.style.display = 'block';
                                card.classList.remove('fade-out');
                                card.classList.add('fade-in');
                            }, delay);
                            hasVisibleItems = true;
                            visibleCount++;
                        } else {
                            card.classList.remove('fade-in');
                            card.classList.add('fade-out');
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 400);
                        }
                    });

                    const existingNoItems = document.querySelector('.no-items');
                    if (!hasVisibleItems) {
                        if (!existingNoItems) {
                            setTimeout(() => {
                                const noItemsDiv = document.createElement('div');
                                noItemsDiv.className = 'no-items';
                                noItemsDiv.innerHTML = `
                                    <i class="fas fa-search"></i>
                                    <h3>No Items Found</h3>
                                    <p>No items match your search criteria.</p>
                                `;
                                itemsGrid.appendChild(noItemsDiv);
                            }, 400);
                        }
                    } else if (existingNoItems) {
                        existingNoItems.classList.add('fade-out');
                        setTimeout(() => {
                            existingNoItems.remove();
                        }, 400);
                    }
                }, 150); // Debounce search for better performance
            });

            // Click on search icon clears the input
            const icon = document.querySelector('.search-icon');
            if (icon) {
                icon.addEventListener('click', () => {
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                    searchInput.focus();
                });
            }
        });
    </script>

    <script type="text/javascript">
        document.querySelector('.mobile-menu-btn')?.addEventListener('click', function() {
        document.querySelector('nav').classList.toggle('active');
    });
    </script>
 </body>
 </html>
 <?php 
$conn->close();
  ?>