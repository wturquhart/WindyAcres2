<?php
$pageTitle = "Windy Acres Cottages & Apiary | Cottage Rental";
include 'header.php';

$bookingFeedback = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $guestName = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $dates     = filter_input(INPUT_POST, 'dates', FILTER_SANITIZE_SPECIAL_CHARS);
    $bookingFeedback = "Thank you, {$guestName}! Your reservation inquiry for {$dates} has been received. We will contact you shortly regarding pre-approval and deposit details.";
}

// Media placeholders array: replace these URLs with local property photos once ready
$placeholders = [
    [
        'url' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Cottage Porch & Countryside'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Vintage Decorated Interiors'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1473081556163-2a17de81fc97?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Working Honeybee Apiary'
    ],
    [
        'url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80',
        'caption' => 'Quiet Farm Grounds & Pasture'
    ]
];
?>

<?php if ($bookingFeedback): ?>
    <div class="card" style="border-left: 5px solid var(--earth-sage); background: #f0f4ef;">
        <p><strong><?php echo $bookingFeedback; ?></strong></p>
    </div>
<?php endif; ?>

<div class="card">
    <h2>Rustic Country Comfort Near Round Top</h2>
    <p style="font-size: 1.1rem; margin-bottom: 1rem;">
        Welcome to <strong>Windy Acres Cottages &amp; Apiary</strong>. Tucked away along Roznov Road, our vintage-decorated cottages offer a peaceful country retreat where you might wake up to the quiet sounds of pasture cows and the gentle hum of our apiary.
    </p>
    <p>
        Located just a few miles from Fayetteville and the renowned <strong>Round Top Antique Show</strong> (one of the largest twice-yearly shows in Texas), our property is tailored for shoppers, collectors, and vendors who want a comfortable place to unwind.
    </p>
</div>

<div class="card">
    <h2>Property & Cottage Preview</h2>
    <div class="gallery-grid">
        <?php foreach ($placeholders as $item): ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars($item['url']); ?>" alt="<?php echo htmlspecialchars($item['caption']); ?>">
                <span class="gallery-caption"><?php echo htmlspecialchars($item['caption']); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2>In-Cottage Amenities</h2>
        <ul class="clean-list">
            <li><strong>Kitchenette:</strong> Refrigerator, microwave, and toaster</li>
            <li><strong>Coffee Setup:</strong> Coffee maker provided in every unit</li>
            <li><strong>Entertainment:</strong> TV in every cottage</li>
            <li><strong>Connectivity:</strong> Wi-Fi provided across units</li>
            <li><strong>Linens:</strong> Fresh linens provided upon request</li>
            <li><strong>Parking:</strong> Dedicated parking directly in front of your cottage</li>
        </ul>
    </div>

    <div class="card">
        <h2>Guest & House Guidelines</h2>
        <ul class="clean-list">
            <li><strong>Check-in:</strong> After 1:00 PM on your scheduled arrival day</li>
            <li><strong>Check-out:</strong> By 12:00 PM (Noon)</li>
            <li><strong>Vendor Trailers:</strong> Cargo and vendor trailers can park on property</li>
            <li><strong>Smoking Policy:</strong> No smoking in cottages. Smoking permitted on porches (cigarette butts must be disposed of properly)</li>
            <li><strong>Trash Service:</strong> Bags provided; leave bags on porch for pick-up or drop off at cans by the gate</li>
            <li><strong>Linens Exchange:</strong> Leave soiled linens in the porch laundry basket</li>
            <li><strong>Security Deposit:</strong> $50 deposit due upon pre-approval (refundable if no damage)</li>
        </ul>
    </div>
</div>

<div class="card" id="reservation-inquiry">
    <h2>Inquire About Availability</h2>
    <form method="POST" action="index.php" style="display: grid; gap: 1rem; max-width: 600px;">
        <div>
            <label style="display:block; font-weight: 600; margin-bottom: 0.2rem;">Full Name</label>
            <input type="text" name="name" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--earth-warm); border-radius: 4px;">
        </div>
        <div>
            <label style="display:block; font-weight: 600; margin-bottom: 0.2rem;">Email or Phone Number</label>
            <input type="text" name="contact" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--earth-warm); border-radius: 4px;">
        </div>
        <div>
            <label style="display:block; font-weight: 600; margin-bottom: 0.2rem;">Requested Dates (Antique Show, Weekend, etc.)</label>
            <input type="text" name="dates" placeholder="e.g., Oct 14 - Oct 18" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--earth-warm); border-radius: 4px;">
        </div>
        <div>
            <label style="display:block; font-weight: 600; margin-bottom: 0.2rem;">Bringing a Vendor Cargo Trailer?</label>
            <select name="trailer" style="width: 100%; padding: 0.6rem; border: 1px solid var(--earth-warm); border-radius: 4px;">
                <option value="no">No</option>
                <option value="yes">Yes (Cargo/Hauling Trailer)</option>
            </select>
        </div>
        <button type="submit" class="btn" style="margin-top: 0.5rem; justify-self: start;">Submit Reservation Request</button>
    </form>
</div>

<?php include 'footer.php'; ?>
