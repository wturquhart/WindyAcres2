<?php
// header.php
if (!isset($pageTitle)) {$pageTitle = "Windy Acres Cottages & Apiary | Fayetteville, TX";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Source+Sans+3:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --earth-sand: #f5f2eb;
            --earth-card: #ffffff;
            --earth-sage: #5b6e58;
            --earth-olive: #3f4f3c;
            --earth-warm: #d9cfbe;
            --earth-text: #2f2e2b;
            --earth-muted: #64635e;
            --accent-gold: #c29547;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Source Sans 3', sans-serif;
            background-color: var(--earth-sand);
            color: var(--earth-text);
            line-height: 1.6;
        }
        header {
            background-color: var(--earth-olive);
            color: #fff;
            padding: 2.5rem 1.5rem;
            text-align: center;
        }
        header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            letter-spacing: 0.05em;
            margin-bottom: 0.3rem;
        }
        header p {
            color: #d1dacb;
            font-size: 1.05rem;
        }
        nav {
            background: #475944;
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 0.85rem 1rem;
        }
        nav a {
            color: #f7f6f2;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            transition: color 0.2s ease;
        }
        nav a:hover { color: var(--accent-gold); }
        .container {
            max-width: 1040px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }
        .card {
            background: var(--earth-card);
            border: 1px solid var(--earth-warm);
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
        h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            color: var(--earth-olive);
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--earth-warm);
            padding-bottom: 0.4rem;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        ul.clean-list { list-style: none; }
        ul.clean-list li {
            padding: 0.5rem 0;
            border-bottom: 1px dashed var(--earth-warm);
        }
        ul.clean-list li strong { color: var(--earth-olive); }
        .badge {
            display: inline-block;
            background: #ece7dc;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }
        .btn {
            display: inline-block;
            background: var(--earth-sage);
            color: white;
            padding: 0.75rem 1.6rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }
        .btn:hover { background: var(--earth-olive); }
        
        /* Gallery Styles */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-top: 1.25rem;
        }
        .gallery-item {
            background: var(--earth-sand);
            border: 1px solid var(--earth-warm);
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .gallery-item img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }
        .gallery-caption {
            padding: 0.6rem 0.8rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--earth-muted);
            text-align: center;
        }

        footer {
            text-align: center;
            padding: 2.5rem 1rem;
            background: #ebe6dc;
            color: var(--earth-muted);
            font-size: 0.9rem;
            border-top: 1px solid var(--earth-warm);
        }
    </style>
</head>
<body>
    <header>
        <h1>Windy Acres Cottages & Apiary</h1>
        <p>1485 Roznov Rd, Fayetteville, Texas &bull; Minutes from the Round Top Antique Corridor</p>
    </header>
    <nav>
        <a href="index.php">The Cottages & Policies</a>
        <a href="local-guide.php">Local Guide & Wineries</a>
        <a href="contact.php">Contact & Location</a>
    </nav>
    <div class="container">
