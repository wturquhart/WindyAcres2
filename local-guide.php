<?php
$pageTitle = "Local Attractions & Wineries | Windy Acres Cottages";
include 'header.php';

$areaPhotos = [
    [
        'url' => 'https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Local Texas Hill Country Wineries'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Historic Towns & Round Top Antiques'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1511497584788-87676104235f?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Lake Fayette Fishing & Parks'
    ]
];
?>

<div class="card">
    <h2>Explore Around Fayetteville & Round Top</h2>
    <p>
        Windy Acres provides a quiet home base minutes away from historic downtown Fayetteville, the sprawling fields of the Round Top Antique Show, and Fayette County's local tasting rooms.
    </p>

    <div class="gallery-grid">
        <?php foreach ($areaPhotos as $photo): ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars($photo['url']); ?>" alt="<?php echo htmlspecialchars($photo['caption']); ?>">
                <span class="gallery-caption"><?php echo htmlspecialchars($photo['caption']); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <span class="badge">Wineries & Libations</span>
        <h2>Wineries, Distilleries & Bars</h2>
        <ul class="clean-list">
            <li>
                <strong>Blue Mule Winery (Fayetteville):</strong> 
                Country winery right off FM 1291 offering tastings, outdoor farm seating, and resident farm animals.
            </li>
            <li>
                <strong>Busted Oak Cellars (Round Top):</strong> 
                Boutique vineyard serving Texas wines with outdoor patio views and weekend live music.
            </li>
            <li>
                <strong>Kooper Family Whiskey Co. (Ledbetter / Round Top):</strong> 
                Handcrafted Texas whiskeys, bourbon tastings, and cocktails.
            </li>
            <li>
                <strong>Round Top Brewing:</strong> 
                Local taproom serving microbrews, artisan bratwursts, and rotating seasonal pours.
            </li>
            <li>
                <strong>Prost on Block 29 (Round Top):</strong> 
                Historic stone cottage wine bar featuring curated international wines and cheese boards.
            </li>
        </ul>
    </div>

    <div class="card">
        <span class="badge">Antiques & Sights</span>
        <h2>Shows, Sights & Dining</h2>
        <ul class="clean-list">
            <li>
                <strong>Round Top Antiques Fair:</strong> 
                Spanning miles along Highway 237 twice a year, drawing dealers and shoppers from across the globe.
            </li>
            <li>
                <strong>Historic Fayetteville Square:</strong> 
                Quiet, walkable 19th-century court square with historic architecture, art galleries, and cafes.
            </li>
            <li>
                <strong>Royers Round Top Café:</strong> 
                Famous for gourmet comfort food, grilled steaks, and scratch-made pies.
            </li>
            <li>
                <strong>Festival Hill (Round Top):</strong> 
                An internationally known 200-acre music institute and botanical garden complex.
            </li>
            <li>
                <strong>Lake Fayette / Oak Thicket Park:</strong> 
                Just minutes down the road for trophy bass fishing, boat ramps, and lakeside walks.
            </li>
        </ul>
    </div>
</div>

<div class="card" style="text-align: center;">
    <h2>Book Your Cottage Stay</h2>
    <p style="margin-bottom: 1.2rem;">Dates fill quickly during the spring and fall antique show weeks.</p>
    <a href="index.php" class="btn">View Availability & Request Dates</a>
</div>

<?php include 'footer.php'; ?>
