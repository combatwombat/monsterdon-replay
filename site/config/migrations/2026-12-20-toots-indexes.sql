-- 2026-12-20: indexes for toot-window queries and /best-of sorting.
--
-- Before this, every "toots between start and end of a movie" query did a full
-- scan of the toots table (no index on created_at). On live (2.7 GB, 128 MB
-- buffer pool) that took ~31 s, which is nearly all of the time it takes to
-- save a movie in backstage.
--
-- Safe to run while the site and worker are up: step 1 is INSTANT, step 2 is
-- built online (INPLACE, LOCK=NONE). It fails instead of locking if MySQL
-- can't do that. Step 2 reads the whole table once, so expect a few minutes.


-- 1) Virtual columns (no table rebuild): "score" for /best-of?sort=score (must
--    stay in sync with BestOf::SORTS) and "has_media" for /best-of?media=any.
ALTER TABLE toots
  ADD COLUMN score INT UNSIGNED AS (favourites_count + 2 * reblogs_count + replies_count) VIRTUAL,
  ADD COLUMN has_media TINYINT(1) AS (has_image OR has_video OR has_audio) VIRTUAL,
  ALGORITHM=INSTANT;


-- 2) Indexes.
--    - idx_visible_created_at: movie windows (toots JSON, subtitles, toot_count,
--      per-movie best-of), plus best-of from/to ranges and counts.
--    - idx_favs/boosts/replies/score: best-of sort order. visible first, created_at
--      last, so "WHERE visible = 1 ORDER BY x DESC, created_at DESC LIMIT 100"
--      reads 100 index entries instead of scanning and sorting the table.
--    - idx_has_*: + visible, so best-of media counts are answered from the index
--      (has_media replaces an OR over three columns, which can't use one index).
--    - `id`: duplicate of the PRIMARY KEY, only costs writes.
ALTER TABLE toots
  DROP INDEX `id`,
  DROP INDEX idx_favs,
  DROP INDEX idx_boosts,
  DROP INDEX idx_has_image,
  DROP INDEX idx_has_video,
  DROP INDEX idx_has_audio,
  ADD INDEX idx_visible_created_at (visible, created_at),
  ADD INDEX idx_favs (visible, favourites_count, created_at),
  ADD INDEX idx_boosts (visible, reblogs_count, created_at),
  ADD INDEX idx_replies (visible, replies_count, created_at),
  ADD INDEX idx_score (visible, score, created_at),
  ADD INDEX idx_has_image (has_image, visible),
  ADD INDEX idx_has_video (has_video, visible),
  ADD INDEX idx_has_audio (has_audio, visible),
  ADD INDEX idx_has_media (has_media, visible),
  ALGORITHM=INPLACE, LOCK=NONE;


-- 3) Optional: clear the best-of cache. It is never purged (entries are only
--    overwritten under the same key) and was ~5 GB on live. Entries now store
--    each toot once instead of twice, and the worker purges expired ones.
--    They regenerate on demand. OPTIMIZE gives the disk space back.
DELETE FROM cache WHERE name LIKE 'best-of:%';
OPTIMIZE TABLE cache;
