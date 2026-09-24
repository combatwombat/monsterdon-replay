<?php $this->include("parts/header", $header); ?>

<h1>Backstage &gt; Movies</h1>

<div class="movies-grid">
    <!-- Add new movie card -->
    <div class="movie-card new">
        <div class="movie-card-header">
            <h3>Add New Movie</h3>
        </div>
        <div class="movie-card-content">
            <div class="field-group col-100">
                <label>Start Datetime *</label>
                <input type="datetime-local" name="start_datetime" value="<?= h(post('start_datetime'));?>" required>
            </div>
            <div class="field-group col-100">
                <label>IMDb ID *</label>
                <input type="text" name="imdb_id" value="<?= h(post('imdb_id'));?>" required pattern="tt[a-z0-9]+" placeholder="tt1234567">
            </div>
            <div class="field-group col-50">
                <label>OG Image Cover Offset</label>
                <input type="number" name="og_image_cover_offset" value="<?= h(isset($_POST['og_image_cover_offset']) ? $_POST['og_image_cover_offset'] : 50);?>" placeholder="50" min="0" max="100">
            </div>
            <div class="field-group col-50">
                <label>
                    <input type="checkbox" name="secondary_feature" value="1" <?= !empty($_POST['secondary_feature']) ? 'checked' : '';?>>
                    Secondary Feature (double feature encore)
                </label>
            </div>
            <div class="field-group col-100">
                <label>Filter Tags (comma-separated, without #)</label>
                <input type="text" name="filter_tags" value="<?= h(isset($_POST['filter_tags']) ? $_POST['filter_tags'] : 'wrongfrogs,monsterdondoublefeature,monstermiru');?>" placeholder="wrongfrogs,monsterdondoublefeature,monstermiru">
            </div>
            <div class="field-group field-group-full extra-code-group">
                <button type="button" class="toggle-section" data-label="Extra Code">+ Extra Code</button>
                <div class="extra-code-content section-content" style="display: none;">
                    <label>Extra Code (optional)</label>
                    <textarea name="extra_code" placeholder="Custom HTML/CSS/JS code for this movie"><?= h(post('extra_code'));?></textarea>
                </div>
            </div>
            <!-- Hidden optional fields -->
            <input style="display: none" type="text" name="title" value="<?= h(post('title'));?>" placeholder="optional">
            <input style="display: none" type="text" name="slug" value="<?= h(post('slug'));?>" pattern="[a-z0-9\-]+" placeholder="optional">
            <input style="display: none" type="date" name="release_date" value="<?= h(post('release_date'));?>" placeholder="optional">
            <input style="display: none" type="number" name="duration" value="<?= h(post('duration'));?>" placeholder="0">
            <input style="display: none" type="number" name="tmdb_id" value="<?= h(post('tmdb_id'));?>" placeholder="optional">
        </div>
        <div class="movie-card-actions">
            <button type="submit" class="add">Add Movie</button>
        </div>
    </div>

    <!-- Existing movies -->
    <?php foreach ($movies as $movie) { ?>
        <div class="movie-card edit" data-id="<?= $movie['id'];?>">
            <div class="movie-card-header">
                <h3><?= h($movie['title']); ?></h3>
                <div class="movie-actions">
                    <div class="button delete">delete</div>
                </div>
            </div>
            <div class="movie-card-content">
                <div class="field-group col-100">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= h($movie['title']);?>" required>
                </div>
                <div class="field-group col-100">
                    <label>Slug</label>
                    <input type="text" name="slug" value="<?= h($movie['slug']);?>" required pattern="[a-z0-9\-]+">
                </div>
                <div class="field-group col-50">
                    <label>Release Date</label>
                    <input type="date" name="release_date" value="<?= h($movie['release_date']);?>" required>
                </div>
                <div class="field-group col-50">
                    <label>Start Datetime</label>
                    <input type="datetime-local" name="start_datetime" value="<?= h($movie['start_datetime']);?>" required>
                </div>
                <div class="field-group col-50">
                    <label>Duration (seconds)</label>
                    <input type="number" name="duration" value="<?= h($movie['duration']);?>" required>
                </div>
                <div class="field-group col-50">
                    <label>IMDb ID</label>
                    <input type="text" name="imdb_id" value="<?= h($movie['imdb_id']);?>" required pattern="tt[a-z0-9]+">
                </div>
                <div class="field-group col-50">
                    <label>TMDB ID</label>
                    <input type="number" name="tmdb_id" value="<?= h($movie['tmdb_id']);?>" required>
                </div>
                <div class="field-group col-50 og-image-cover-offset">
                    <label>OG Image Cover Offset</label>
                    <div class="input-with-link">
                        <input type="number" name="og_image_cover_offset" value="<?= h($movie['og_image_cover_offset']);?>" min="0" max="100" required>
                        <a href="/media/covers/<?= $movie['imdb_id'];?>_ogimage.png?v=<?= time();?>" class="og-image-link" target="_blank" title="open generated og:image">
                            <?= icon("image-line");?>
                        </a>
                    </div>
                </div>
                <div class="field-group col-50">
                    <label>
                        <input type="checkbox" name="secondary_feature" value="1" <?= !empty($movie['secondary_feature']) ? 'checked' : '';?>>
                        Secondary Feature
                    </label>
                </div>
                <div class="field-group field-group-full og-editor-group">
                    <button type="button" class="toggle-section" data-label="OG Image Editor">+ OG Image Editor</button>
                    <div class="og-editor section-content" style="display: none;" data-imdb-id="<?= h($movie['imdb_id']);?>" data-cover-opacity="<?= \App\Helpers\TMDB::OG_IMAGE_COVER_OPACITY;?>">
                        <canvas width="1200" height="630"></canvas>
                        <input type="range" min="0" max="100" step="1" value="<?= h($movie['og_image_cover_offset']);?>" title="drag the image or use this slider">
                    </div>
                </div>
                <div class="field-group col-100">
                    <label>Filter Tags (comma-separated, without #)</label>
                    <input type="text" name="filter_tags" value="<?= h($movie['filter_tags']);?>" placeholder="wrongfrogs,monsterdondoublefeature,monstermiru">
                </div>
                <div class="field-group field-group-full extra-code-group">
                    <button type="button" class="toggle-section" data-label="Extra Code"><?= !empty($movie['extra_code']) ? '- Extra Code' : '+ Extra Code'; ?></button>
                    <div class="extra-code-content section-content" style="display: <?= !empty($movie['extra_code']) ? 'block' : 'none'; ?>;">
                        <textarea name="extra_code" placeholder="Custom HTML/CSS/JS code for this movie. Inserted at the end of the movie page."><?= h($movie['extra_code']);?></textarea>
                    </div>
                </div>
            </div>
            <div class="movie-card-actions">
                <span class="save-status"></span>
                <button type="submit" class="save" disabled>Save</button>
            </div>
        </div>
    <?php } ?>
</div>

<script>
    ready(() => {

        const cardData = card => ({
            title: card.find('[name=title]').value,
            slug: card.find('[name=slug]').value,
            release_date: card.find('[name=release_date]').value,
            start_datetime: card.find('[name=start_datetime]').value,
            duration: card.find('[name=duration]').value,
            imdb_id: card.find('[name=imdb_id]').value,
            tmdb_id: card.find('[name=tmdb_id]').value,
            og_image_cover_offset: card.find('[name=og_image_cover_offset]').value,
            secondary_feature: card.find('[name=secondary_feature]').checked ? 1 : 0,
            filter_tags: card.find('[name=filter_tags]').value,
            extra_code: card.find('[name=extra_code]').value
        });

        // example: {"status":"error","errors":{"foo":["bar"],"bar":["baakjhsjh"]}}
        const alertErrors = result => {
            let errorString = '';
            for (const key in result.errors) {
                errorString += key + ': ' + result.errors[key].join(', ') + '\n';
            }
            alert(errorString);
        };

        // toggle collapsible sections (extra code, og image editor)
        findAll('.toggle-section').forEach(btn => {
            btn.on('click', () => {
                const content = btn.parentNode.find('.section-content');
                const isVisible = content.style.display !== 'none';

                if (isVisible) {
                    content.hide();
                } else {
                    content.show();
                    if (content.classList.contains('og-editor')) {
                        initOGEditor(content);
                    }
                }
                btn.textContent = (isVisible ? '+ ' : '- ') + btn.dataset.label;
            });
        });

        // add
        find('.movie-card.new button[type="submit"]').on("click", async () => {
            const result = await request("/backstage/movies", "POST", cardData(find('.movie-card.new')), "json");

            if (result.status === 'error') {
                alertErrors(result);
            } else {
                location.reload();
            }
        });

        // delete
        findAll('.movie-card.edit .delete').forEach(el => {
            el.on('click', async () => {
                if (confirm('Really?')) {
                    await request("/backstage/movies/" + el.closest(".movie-card").dataset.id, "DELETE");
                    location.reload();
                }
            });
        });

        // edit: mark card dirty on change, save explicitly via button (or enter in an input)
        const setDirty = (card, dirty) => {
            card.classList.toggle('dirty', dirty);
            card.find('button.save').disabled = !dirty;
            if (dirty) {
                card.find('.save-status').textContent = 'unsaved changes';
            }
        };

        const save = async card => {
            const button = card.find('button.save');
            const status = card.find('.save-status');
            button.disabled = true;
            status.textContent = 'saving…';

            let result;
            try {
                result = await request("/backstage/movies/" + card.dataset.id, "POST", cardData(card), "json");
            } catch (e) {
                result = {status: 'error', errors: {general: [e.message]}};
            }

            if (result.status === 'error') {
                button.disabled = false;
                status.textContent = 'not saved';
                alertErrors(result);
                return;
            }

            setDirty(card, false);
            status.textContent = 'saved ✓';
            card.find('.movie-card-header h3').textContent = card.find('[name=title]').value;
            const link = card.find('.og-image-link');
            link.href = link.href.replace(/\?.*$/, '') + '?v=' + Date.now();
        };

        findAll('.movie-card.edit').forEach(card => {
            card.findAll('input, textarea').forEach(el => {
                el.on('input', () => setDirty(card, true));
                el.on('change', () => setDirty(card, true));
                if (el.tagName === 'INPUT') {
                    el.on('keydown', e => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            save(card);
                        }
                    });
                }
            });
            card.find('button.save').on('click', () => save(card));
        });

        window.addEventListener('beforeunload', e => {
            if (find('.movie-card.dirty')) {
                e.preventDefault();
            }
        });


        // og:image editor. mirrors TMDB::createOGImage(): bg, cover (width-fit, saturation boosted,
        // OG_IMAGE_COVER_OPACITY, shifted by offset), fg on top
        const loadImage = src => new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('could not load ' + src));
            img.src = src;
        });

        let templates; // [bg, fg], shared by all editors
        const loadTemplates = () => templates ??= Promise.all([
            loadImage('/img/og-image_bg.png'),
            loadImage('/img/og-image_fg.png')
        ]);

        // same algorithm as TMDB::boostSaturation()
        const boostSaturation = (canvas, factor) => {
            const ctx = canvas.getContext('2d');
            const data = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const px = data.data;
            for (let i = 0; i < px.length; i += 4) {
                const gray = 0.3 * px[i] + 0.59 * px[i + 1] + 0.11 * px[i + 2];
                px[i] = gray + (px[i] - gray) * factor;
                px[i + 1] = gray + (px[i + 1] - gray) * factor;
                px[i + 2] = gray + (px[i + 2] - gray) * factor;
            }
            ctx.putImageData(data, 0, 0);
        };

        async function initOGEditor(editor) {
            if (editor.dataset.initialized) {
                return;
            }
            editor.dataset.initialized = '1';

            const card = editor.closest('.movie-card');
            const numberInput = card.find('[name=og_image_cover_offset]');
            const range = editor.find('input[type=range]');
            const canvas = editor.find('canvas');
            const ctx = canvas.getContext('2d');
            const W = canvas.width, H = canvas.height;

            let bg, fg, cover;
            try {
                [[bg, fg], cover] = await Promise.all([
                    loadTemplates(),
                    loadImage('/media/covers/' + editor.dataset.imdbId + '.jpg')
                ]);
            } catch (e) {
                editor.textContent = e.message;
                return;
            }

            // resized + saturated cover, rendered once
            const coverCanvas = document.createElement('canvas');
            coverCanvas.width = W;
            coverCanvas.height = Math.floor(cover.naturalHeight / cover.naturalWidth * W);
            coverCanvas.getContext('2d').drawImage(cover, 0, 0, coverCanvas.width, coverCanvas.height);
            boostSaturation(coverCanvas, 1.4);
            const overflow = coverCanvas.height - H;

            const clamp = v => Math.max(0, Math.min(100, Math.round(v)));

            const render = () => {
                const offset = clamp(numberInput.value);
                ctx.globalAlpha = 1;
                ctx.drawImage(bg, 0, 0, W, H);
                ctx.globalAlpha = editor.dataset.coverOpacity / 100;
                ctx.drawImage(coverCanvas, 0, -Math.round(overflow * offset / 100));
                ctx.globalAlpha = 1;
                ctx.drawImage(fg, 0, 0, W, H);
            };

            const setOffset = value => {
                value = clamp(value);
                if (String(value) !== numberInput.value) {
                    numberInput.value = value;
                    setDirty(card, true);
                }
                range.value = value;
                render();
            };

            range.on('input', () => setOffset(range.value));
            numberInput.on('input', () => {
                range.value = clamp(numberInput.value);
                render();
            });

            // drag the image vertically. dragging down reveals the upper part of the cover -> smaller offset
            let dragStartY = null, dragStartOffset = 0;
            canvas.on('pointerdown', e => {
                if (overflow <= 0) {
                    return;
                }
                canvas.setPointerCapture(e.pointerId);
                dragStartY = e.clientY;
                dragStartOffset = Number(numberInput.value) || 0;
                canvas.classList.add('dragging');
            });
            canvas.on('pointermove', e => {
                if (dragStartY === null) {
                    return;
                }
                const scale = H / canvas.getBoundingClientRect().height; // css px -> canvas px
                const dy = (e.clientY - dragStartY) * scale;
                setOffset(dragStartOffset - dy / overflow * 100);
            });
            const endDrag = () => {
                dragStartY = null;
                canvas.classList.remove('dragging');
            };
            canvas.on('pointerup', endDrag);
            canvas.on('pointercancel', endDrag);

            if (overflow <= 0) {
                range.disabled = true;
            }
            render();
        }
    });
</script>

<?php $this->include("parts/footer"); ?>