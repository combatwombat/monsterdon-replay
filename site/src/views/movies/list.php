<?php $this->include("parts/header", $header); ?>

<div class="content">
    <div class="info">
        <a href="https://wiki.neuromatch.social/Monsterdon" target="_blank">#monsterdon</a> is a weekly monster movie watch party on <a href="https://joinmastodon.org/" target="_blank">Mastodon</a>, organized by <a href="https://timeloop.cafe/@Taweret">Taweret</a> and held at 6 PM Pacific on Sundays. We have <a href="https://monsterdonbingo.neocities.org/" target="_blank">Bingo Cards</a>, a <a href="https://eggplant.place/collection/6ICD4rDFsYEIcTpY8UTpdk">database</a>, <a href="https://www.threadless.com/shop/@thediremushrump/design/monsterdon-doodles-color/">T-Shirts</a>, <a href="https://gallery.don.monster/">statistics</a>, <a href="https://hachyderm.io/tags/MonsterdonDoubleFeature">double features</a> and <a href="https://hachyderm.io/tags/MonsterdonDrink">drinks</a>. If you missed it, replay the toots here and watch along.<br>
        <br>
        Also, for the second time, <a class="xmas-hashtag" href="https://mastodon.social/tags/MonsterdonSavesChristmas" target="_blank" aria-label="#MonsterdonSavesChristmas"><?php foreach (mb_str_split('#MonsterdonSavesChristmas') as $char): ?><span><?= $char ?></span><?php endforeach; ?></a>!
        Donate to any charity and help beat last year's $13k. <a href="https://timeloop.cafe/@Taweret/117813948092395637" target="_blank">More Info</a>.

    </div>

    <div class="movies-filter">
        <div class="row">
            <div class="col col-switch">
                <div class="setting-checkbox">
                    <div class="col col-checkbox">
                        <input type="checkbox" class="checkbox" id="include-secondary-features" <?= $includeSecondaryFeatures ? 'checked' : '';?>>
                        <label for="include-secondary-features" class="switch"></label>
                    </div>
                    <div class="col col-label">
                        <label for="include-secondary-features">Include Double Features <img src="/img/wrongfrog.png" draggable="false" alt="wrong frog"></label>
                    </div>
                </div>
            </div>
            <div class="col col-count">
                <?= $totalCount;?> <?= $totalCount === 1 ? 'movie' : 'movies';?>
            </div>
            <div class="col col-search">
                <form class="search-field<?= $search !== '' ? ' has-value' : '';?>" method="get" action="/" role="search">
                    <input type="search" name="s" value="<?= h($search);?>" placeholder="Search..." autocomplete="off" aria-label="Search movies">
                    <button type="button" class="icon" aria-label="<?= $search !== '' ? 'Clear search' : 'Search';?>">
                        <svg class="icon-search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z"></path></svg>
                        <svg class="icon-clear" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="movies-results">
    <ul class="movies">
        <?php foreach ($movies as $movie) {

            // $startDatetime is UTC. convert it to pacific time
            $startDatetime = new DateTime($movie['start_datetime']);
            $startDatetime->setTimezone(new DateTimeZone('America/Los_Angeles'));
            $movie['start_datetime'] = $startDatetime->format('Y-m-d H:i:s');

            ?>
            <li class="movie <?= $movie['is_in_future'] ? ' is-in-future' : '';?> <?= $movie['is_running'] ? ' is-running' : '';?> <?= !empty($movie['secondary_feature']) ? ' is-secondary-feature' : '';?>" <?= !empty($movie['secondary_feature']) ? ' title="#WrongFrogs"' : '';?>>
                <a href="/<?= h($movie['slug']); ?>">
                    <div class="inner">
                        <div class="col col-cover">
                            <img src="/media/covers/<?= $movie['imdb_id'];?>_thumb.jpg" alt="Cover for <?= h($movie['title']);?>" loading="lazy" width="100" height="150">
                        </div>
                        <div class="col col-content">
                            <div class="top">
                                <h2 class="title">
                                <span class="name">
                                    <?= h($movie['title']);?>
                                </span>
                                </h2>
                                <div class="meta">
                                <span class="release-date" title="<?= h($movie['release_date']);?>">
                                <?= h(substr($movie['release_date'], 0, 4));?>
                                </span>
                                    &middot;
                                    <span><?= formatDuration($movie['duration']); ?></span> &middot;
                                    <span><?= $movie['toot_count'];?> toots</span>
                                </div>
                            </div>
                            <div class="bottom">
                                <div class="start_datetime">
                                    <?php if ($movie['is_running']) { ?>
                                        <strong>Happening now!</strong><br>
                                        Go over to Mastodon. The toots are finished recording an hour after the movie ends.
                                    <?php } else { ?>
                                        <?= $movie['is_in_future'] ? 'To be watched' : 'Watched';?> on <?= formatDateTime($movie['start_datetime'], "d MMMM yyyy"); ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </a>
            </li>

        <?php } ?>
    </ul>

    <?php if (empty($movies)) { ?>
        <p class="no-movies">No movies found<?= $search !== '' ? ' for &ldquo;' . h($search) . '&rdquo;' : '';?>.</p>
    <?php } ?>

    <?php if ($totalPages > 1) { ?>
        <?php
        $pageUrl = function($p) use ($search) {
            $query = [];
            if ($search !== '') {
                $query['s'] = $search;
            }
            if ($p > 1) {
                $query['page'] = $p;
            }
            return '/' . ($query ? '?' . h(http_build_query($query)) : '');
        };
        ?>
        <div class="pagination">
            <div class="col col-prev">
                <div class="link-wrap">
                    <?php if ($page > 1) { ?>
                        <a href="<?= $pageUrl($page - 1);?>" class="page-link prev">
                            <svg width="10" height="15" viewBox="0 0 10 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.5 1L2 7.5L8.5 14" stroke="currentColor" stroke-width="2"></path>
                            </svg>
                            <span>Newer</span>
                        </a>
                    <?php } ?>
                </div>
            </div>
            <div class="col col-all">
                <select class="all-pages" onchange="window.location.href = this.value">
                    <?php for ($p = 1; $p <= $totalPages; $p++) { ?>
                        <option value="<?= $pageUrl($p);?>" <?= $p === $page ? 'selected' : '';?>><?= $p;?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col col-next">
                <div class="link-wrap">
                    <?php if ($page < $totalPages) { ?>
                        <a href="<?= $pageUrl($page + 1);?>" class="page-link next">
                            <svg width="10" height="15" viewBox="0 0 10 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 1L8 7.5L1.5 14" stroke="currentColor" stroke-width="2"></path>
                            </svg>
                            <span>Older</span>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
</div>

<?php $this->include("parts/footer"); ?>