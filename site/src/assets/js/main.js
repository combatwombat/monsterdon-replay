ready(() => {

    if (find('.page-movies')) {
        const includeSecondary = find('#include-secondary-features');
        if (includeSecondary) {
            includeSecondary.on('change', () => {
                const value = includeSecondary.checked ? '1' : '0';
                document.cookie = 'include_secondary_features=' + value + '; path=/; max-age=31536000; SameSite=Lax';
                // keep an active search, but start over on page 1
                const search = new URLSearchParams(window.location.search).get('s');
                window.location.href = search ? '/?s=' + encodeURIComponent(search) : '/';
            });
        }

        // search field: loupe while empty, x to clear once there's something in it.
        // results show up while typing: we fetch the server-rendered page for the
        // term (debounced) and swap in the list, count and pagination.
        const searchField = find('.search-field');
        if (searchField) {
            const searchInput = searchField.find('input');
            const searchIcon = searchField.find('.icon');
            const searchResults = find('.movies-results');
            const searchCount = find('.movies-filter .col-count');
            const body = find('body');

            const SEARCH_DEBOUNCE = 250;
            let searchTimer = null;
            let searchController = null;
            let lastSearchTerm = searchInput.value.trim();

            const updateSearchIcon = () => {
                const hasValue = searchInput.value.trim() !== '';
                searchField.classList.toggle('has-value', hasValue);
                searchIcon.setAttribute('aria-label', hasValue ? 'Clear search' : 'Search');
            };

            const searchUrl = (term) => term !== '' ? '/?s=' + encodeURIComponent(term) : '/';

            const runSearch = async (term) => {
                if (term === lastSearchTerm) {
                    return;
                }
                lastSearchTerm = term;

                // a newer search wins, drop the one still in flight
                if (searchController) {
                    searchController.abort();
                }
                const controller = new AbortController();
                searchController = controller;

                body.classList.add('is-searching');

                try {
                    const res = await fetch(searchUrl(term), {signal: controller.signal});
                    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                    const newResults = doc.querySelector('.movies-results');
                    const newCount = doc.querySelector('.movies-filter .col-count');

                    if (!newResults || !newCount) {
                        throw new Error('unexpected response');
                    }

                    searchResults.innerHTML = newResults.innerHTML;
                    searchCount.innerHTML = newCount.innerHTML;

                    // linkable url, but no history entry per keystroke
                    history.replaceState(null, '', searchUrl(term));

                } catch (err) {
                    if (err.name === 'AbortError') {
                        return;
                    }
                    // something went wrong, let the server render the page the normal way
                    window.location.href = searchUrl(term);
                    return;
                }

                if (searchController === controller) {
                    body.classList.remove('is-searching');
                }
            };

            const scheduleSearch = () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => runSearch(searchInput.value.trim()), SEARCH_DEBOUNCE);
            };

            searchInput.on('input', () => {
                updateSearchIcon();
                scheduleSearch();
            });
            updateSearchIcon();

            // enter: search right away instead of waiting for the debounce
            searchField.on('submit', (e) => {
                e.preventDefault();
                clearTimeout(searchTimer);
                runSearch(searchInput.value.trim());
            });

            searchIcon.on('click', (e) => {
                e.preventDefault();
                if (searchInput.value !== '') {
                    searchInput.value = '';
                    updateSearchIcon();
                    clearTimeout(searchTimer);
                    runSearch('');
                }
                searchInput.focus();
            });
        }
    }

    if (find('.page-movie')) {

        // show / hide info box
        const body = find('body');
        const header = find('header');
        find('.open-movie-info').on('click', (e) => {
            e.preventDefault();
            body.classList.toggle("movie-info-closed");
        });

        find('.movie-info .close').on('click', (e) => {
            e.preventDefault();
            body.classList.add("movie-info-closed");
        });

    }

});


async function TootPlayer(slug) {

    let toots = await request("/api/toots/" + slug, "GET", [], "json");

    if (!toots) {
        return;
    }

    const els = {
        body: find('body'),
        player: find('.player'),
        tootsContainer: find('.toots'),
        currentTime: find('.current-time'),
        overallTime: find('.overall-time'),
        playPauseButton: find('.play-pause-button'),
        inputCurrentTime: find('.input-current-time'),
        openSettings: find('.open-settings'),
        inputSettingCompact: find('#setting-compact'),
        inputSettingHideHashtags: find('#setting-hide-hashtags'),
        tootsStartButton: find('.toots-start-button'),
    }

    const overallCurrentTime = els.inputCurrentTime.getAttribute('max');

    let currentTime = 0.0;
    let playing = false;
    let showTimeLeft = true;

    let startTime = 0; // when did we press play?
    let startCurrentTime = 0; // what was the time when we pressed play?
    let oldCurrentTime = -1; // what was the last time we updated the display?

    let prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    updateDisplay();

    function startPlaying() {
        playing = true;
        els.player.classList.add("playing");

        startTime = Date.now() / 1000;
        startCurrentTime = currentTime;
        oldCurrentTime = currentTime - 1;
        advanceTime();
    }

    function stopPlaying() {
        playing = false;
        els.player.classList.remove("playing");
    }


    function advanceTime(timestamp) {

        let elapsedTime = (Date.now() / 1000) - startTime;

        currentTime = startCurrentTime + elapsedTime;

        if (currentTime > overallCurrentTime) {
            currentTime = overallCurrentTime;
            stopPlaying();
        }
        if (Math.floor(oldCurrentTime) !== Math.floor(currentTime)) {
            updateDisplay();
            showTootsBeforeTime(currentTime);
        }

        oldCurrentTime = currentTime;

        if (playing) {
            requestAnimationFrame(advanceTime);
        }

    }


    // display all toots that have a time_delta before the given time
    function showTootsBeforeTime(seconds) {
        toots.forEach( (toot) => {
            if (toot.time_delta <= seconds) {
                toot.el.style.display = 'block';
            } else {
                toot.el.style.display = 'none';
            }
        });
    }

    function onTimeScrub(seconds) {
        startTime = Date.now() / 1000;
        currentTime = seconds;
        startCurrentTime = currentTime;
        updateDisplay();
        showTootsBeforeTime(seconds);
    }

    function updateDisplay() {
        els.currentTime.innerText = formatTime(currentTime);
        els.inputCurrentTime.value = currentTime;

        if (showTimeLeft) {
            const timeLeft = overallCurrentTime - currentTime;
            els.overallTime.innerText = "-" + formatTime(timeLeft);

        } else {
            els.overallTime.innerText = formatTime(overallCurrentTime);
        }

    }


    // extra wrapper to append toots to, instead of directly into the dom. slightly faster.
    let tootsWrapper = document.createElement('div');

    // build html elements for each toot
    toots.forEach( (toot, index) => {

        // create toot element with string literals
        let tootHTML = `<div class="toot" style="display: none;" data-id="${toot.id}">
            <a href="${toot.url}" target="_blank" class="toot-header">
                <div class="col col-image">
                    <img src="/media/avatars/${toot.account.id}.jpg" alt="${toot.account.display_name}" loading="lazy">
                </div>
                <div class="col col-name">
                    <div class="display-name">${toot.account.display_name}</div>
                    <div class="acct">${toot.account.acct}</div>
                </div>
                <div class="col col-created_at">
                    ${formatTime(toot.time_delta)}
                </div>
            </a>
            <div class="toot-body">
                ${toot.content}
            </div>`

        if (toot.media_attachments.length > 0) {

            tootHTML += `<div class="toot-media-attachments">`;

            toot.media_attachments.forEach( (media) => {



                if (media.type === "image") {
                    tootHTML += `<div class="media media-image"><a href="/media/originals/${media.id}.${media.extension}" target="_blank"><img src="/media/previews/${media.id}.jpg" alt="${media.description}" loading="lazy"></a></div>`;

                } else if (media.type === "video") {
                    tootHTML += `<div class="media media-video"><video controls>
                        <source src="/media/originals/${media.id}.${media.extension}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video></div>`;

                } else if (media.type === "gifv") {
                    tootHTML += `<div class="media media-gifv">
                        <video autoplay loop muted playsinline>
                            <source src="/media/originals/${media.id}.${media.extension}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>`;

                } else {
                    tootHTML += `<div class="media media-misc">
                        <div style="height: 400px; background: red;">${media.type}</div>
                    </div>`;
                }
            });
            tootHTML += `</div>`;
        }

        tootHTML += `</div>`;


        let tootElement = document.createElement('div');
        tootElement.innerHTML = tootHTML.trim();
        tootElement = tootElement.firstChild;

        toots[index].el = tootElement;

        tootsWrapper.append(tootElement);

    });

    els.tootsContainer.append(tootsWrapper);

    els.body.classList.add("toots-loaded");


    // scrub on timeline
    els.inputCurrentTime.on('input', (e) => {
        onTimeScrub(parseInt(e.target.value));
        els.body.classList.add("playing-started");
    });

    // play / pause
    els.playPauseButton.on('click', (e) => {
        e.preventDefault();
        if (playing) {
            stopPlaying();
        } else {
            startPlaying();
            els.body.classList.add("playing-started");
        }
    });

    // toggle between showing the time left and overall time
    els.overallTime.on('click', (e) => {
        showTimeLeft = !showTimeLeft;
        updateDisplay();
    });

    // open settings
    els.openSettings.on('click', (e) => {
        e.preventDefault();
        els.player.classList.toggle("settings-open");
    });

    // click anywhere outside player: close settings
    // don't bubble up click if player is open
    document.on('click', (e) => {
        if (!els.player.contains(e.target)) {
            if (els.player.classList.contains("settings-open")) {
                els.player.classList.remove("settings-open");
                e.preventDefault();
            }
        }
    });

    on("click", ".settings .col-label", (e) => {
         e.target.parentElement.find('.col-checkbox input').click();
    });

    // settings input
    els.inputSettingCompact.on("change", (e) => {
        if (e.target.checked) {
            els.body.classList.add("style-compact");
        } else {
            els.body.classList.remove("style-compact");
        }
    });

    els.inputSettingHideHashtags.on("change", (e) => {
        if (e.target.checked) {
            els.body.classList.add("style-hide-hashtags");
        } else {
            els.body.classList.remove("style-hide-hashtags");
        }
    });

    // start button
    els.tootsStartButton.on('click', (e) => {
        e.preventDefault();
        els.body.classList.add("playing-started");
        startPlaying();
    });

}