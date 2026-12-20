<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover the Municipal Library, find out how to become a member, and plan your visit.">
    <title>Municipal Library</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/library.css?v=10">
    <script defer src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
    <script defer src="assets/js/library-map.js"></script>
    <script defer src="assets/js/library-nav.js"></script>
</head>
<body class="site-page library-home">
    <?php $showSectionLinks = true; require __DIR__ . '/includes/navbar.php'; ?>
    <main class="library-home-main">
        <?php require __DIR__ . '/includes/header.php'; ?>
        <section class="library-overview" id="overview" aria-labelledby="overview-title">
            <h2 id="overview-title">At the Library</h2>
            <div class="library-topics">
                <div>
                    <h3>Explore the collection</h3>
                    <p>Browse fiction, non-fiction and reference books. Ask a librarian for a recommendation or help finding a particular title.</p>
                </div>
                <div>
                    <h3>Read and study</h3>
                    <p>Take a seat with a book, work on an assignment or look up a topic you want to understand better.</p>
                </div>
                <div>
                    <h3>Become a member</h3>
                    <p>Use the registration code provided by the library to create your online account. Once registered, log in with your email and password.</p>
                </div>
            </div>
        </section>

        <section class="library-about" id="about" aria-labelledby="about-title">
            <img src="pictures/library-exterior.jpg" alt="The facade of a public library" width="840" height="630" loading="lazy">
            <div class="library-about-text">
                <h2 id="about-title">About Us</h2>
                <p>The Municipal Library is a shared space for readers of all ages. Families can discover stories to read together, students can work on projects, and anyone curious about a topic can explore it at their own pace.</p>
                <p>On your first visit, a librarian can show you around, help you find books to suit your interests, and explain how borrowing works. Your online account gives you a way to sign in as a library member between visits.</p>
                <a class="library-text-link" href="#contact">Plan your visit <span aria-hidden="true">↓</span></a>
            </div>
        </section>

        <section class="library-contact" id="contact" aria-labelledby="contact-title">
            <h2 id="contact-title">Contact and Location</h2>
            <div class="library-contact-panel">
                <div class="library-contact-details">
                    <div>
                        <h3>Contact details</h3>
                        <p>The library’s phone number and email address will be published here.</p>
                    </div>
                    <div>
                        <h3>Address</h3>
                        <p>The library’s address will be published here. The map shows an example location in Athens.</p>
                    </div>
                    <a class="library-text-link" href="https://www.openstreetmap.org/?mlat=37.9838&amp;mlon=23.7275#map=13/37.9838/23.7275">
                        Open in OpenStreetMap <span aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="library-map-panel">
                    <div class="library-map" id="library-map" role="region" aria-label="Map showing an example location in Athens"
                        data-latitude="37.9838" data-longitude="23.7275" data-zoom="13" data-label="Example location in Athens"></div>
                    <p class="library-map-status" id="map-status" role="status">If the interactive map is unavailable, you can open it in OpenStreetMap.</p>
                </div>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/auth.js"></script>
</body>
</html>
