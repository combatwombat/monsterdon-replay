<?php $this->include("parts/header", $header); ?>


    <div class="content">
    <h1>Privacy Policy</h1>
    <h3>Last updated 31. December 2026</h3>

    <hr>

    <h2>Public Mastodon Content</h2>
    <p>Our website displays public posts from the Mastodon network that use specific hashtags. Please note:</p>
    <ul>
        <li><strong>Content Source:</strong> The posts shown on our site are sourced from public Mastodon feeds based on specific hashtags. These posts were not created on our platform.</li>
        <li><strong>Content Collection:</strong> Our site automatically collects and displays public posts that include certain hashtags. The users who created these posts are not directly involved in or notified of this process.</li>
        <li><strong>Media Storage:</strong> We store and display media (such as images and videos) associated with the collected Mastodon posts.</li>
        <li><strong>Content Responsibility:</strong> We do not create, control, or moderate the content displayed from Mastodon posts. We are not responsible for the accuracy, appropriateness, or legality of these posts or associated media.</li>
        <li><strong>Data Retention:</strong> We store Mastodon posts and their associated media indefinitely. This means that content may remain on our site even if it has been deleted from the original Mastodon instance.</li>
        <li><strong>User Rights:</strong> If you find content pertaining to you that you believe violates your rights, please contact us using the information provided in the "Contact" section of this policy.</li>
        <li><strong>Content Removal:</strong> While we do not directly control the content, we will consider reasonable requests for content removal from our site. Please note that removing content from our site does not remove it from the original Mastodon instance.</li>
        <li><strong>Public Nature of Content:</strong> All posts and media displayed on our site were publicly available on Mastodon and tagged with specific hashtags. Users should be aware that posting publicly with these hashtags may result in their content being displayed and stored on our site indefinitely.</li>
    </ul>
    <p>By using our service, you acknowledge that we are aggregating, displaying, and storing publicly available content based on hashtags, and that we are not responsible for the nature or content of the posts or media shown.</p>


    <h2>Movie Cover Images</h2>

    <p>Our website displays movie cover images sourced from The Movie Database (TMDB). These images are hosted on our servers after being obtained from TMDB. The use of these images is subject to TMDB's terms of service and applicable copyright laws. We acknowledge TMDB as the source of these images in compliance with their attribution requirements. If you believe any use of these images infringes on copyright or other rights, please contact us using the information provided in the "Contact" section of this policy.</p>

    <h2>Cookies</h2>
    <p>
        This website does not use cookies, except for a necessary session cookie on the non-public parts of the site.
    </p>

    <h2>Visitor Statistics</h2>
    <p>
        We count page views with robalytics, our own counter. It uses no cookies, stores nothing on your device and doesn't recognise you when you return. For each view we save the page, the website you came from, country, device type, browser and hour. Your IP address is only used briefly in memory, to find the country and filter out bots and abuse. It is never saved.
    </p>
    <p>
        Legal basis: legitimate interest in knowing how much the site is used (Art. 6(1)(f) GDPR). Details and how to object: <a href="https://robalytics.gerlach.dev/privacy">robalytics.gerlach.dev/privacy</a>
    </p>

    <h2>Server Log Files</h2>
    <p>
        We collect and store information in server log files. Your browser automatically transmits this information to us. These are:
    </p>
    <ul>
        <li>Browser type and browser version</li>
        <li>Operating system used</li>
        <li>Referrer URL</li>
        <li>Time of the server request</li>
    </ul>
    <p>
        This data cannot be assigned to specific individuals. This data is not combined with other data sources.
    </p>

    <h2>SSL Encryption</h2>
    <p>
        This site uses SSL encryption for security reasons and to protect the transmission of confidential content, such as the requests you send to us as the site operator. You can recognize an encrypted connection by the fact that the address line of the browser changes from "http://" to "https://" and by the lock icon in your browser line.
        When SSL encryption is activated, the data you transmit to us cannot be read by third parties.
    </p>

    <h2>Site usage by children</h2>
    <p>
        Our site, products and services are all directed to people who are at least 16 years old. If you are under the age of 16, per the requirements of the GDPR (General Data Protection Regulation) do not use this site.
    </p>

    <h2>Contact</h2>
    <p>
        <a href="mailto:<?= h($this->config('contact.email'));?>?subject=Mastodon+Replay"><?= h($this->config('contact.email'));?></a>
    </p>

</div>

<?php $this->include("parts/footer"); ?>