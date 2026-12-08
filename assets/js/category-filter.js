/**
 * Category Archive live filter — plain vanilla JavaScript.
 *
 * Pills in [eichefam_top_tags] are real links to the tag archives, so
 * without JavaScript they still work as plain navigation. With
 * JavaScript, this script intercepts the click and updates the Query
 * Loop in place: it fetches the current category's posts filtered by
 * the selected tag from the WordPress REST API and re-renders the
 * results list (title, date, excerpt only).
 *
 * Deliberately NO Interactivity API dependency: an earlier version
 * depended on 'wp-interactivity', which WordPress does not register
 * on the front end by default, and every category archive showed a
 * PHP notice ("enqueued with dependencies that are not registered:
 * wp-interactivity"). This script has no dependencies at all.
 *
 * Selected state is dark fill + checkmark, NOT an underline.
 * Rows are rendered with the same pinned grid columns as the
 * server-rendered archive rows (.eiche-archive-text col 2,
 * .eiche-archive-date col 3), so filtered results look identical —
 * and posts without a featured image simply leave column 1 empty.
 */
(function () {
	var root = document.querySelector('.eiche-filter');
	if (!root) {
		return;
	}
	var results = document.getElementById('eichefam-filter-results');
	var categoryId = root.getAttribute('data-category-id') || '';
	var pills = Array.prototype.slice.call(root.querySelectorAll('[data-tag]'));

	function setPressed(active) {
		pills.forEach(function (pill) {
			var isActive = pill === active;
			pill.setAttribute('aria-pressed', isActive ? 'true' : 'false');
			var label = pill.getAttribute('data-label') || pill.textContent.replace(/^✓\s*/, '');
			pill.setAttribute('data-label', label);
			pill.textContent = isActive ? '✓ ' + label : label;
		});
	}

	function renderPosts(posts) {
		if (!results) {
			return;
		}
		if (!posts.length) {
			results.innerHTML = '<p>No posts with that tag in this category.</p>';
			return;
		}
		results.innerHTML = posts
			.map(function (post) {
				var date = new Date(post.date).toLocaleDateString('en-US', {
					month: 'short',
					day: 'numeric',
					year: 'numeric',
				});
				var excerpt = post.excerpt && post.excerpt.rendered ? post.excerpt.rendered : '';
				return (
					'<article class="eiche-archive-row"><div class="eiche-archive-text"><h3 class="eiche-post-title"><a href="' +
					post.link +
					'">' +
					post.title.rendered +
					'</a></h3><div>' +
					excerpt +
					'</div></div><time class="eiche-archive-date" datetime="' +
					post.date +
					'">' +
					date +
					'</time></article>'
				);
			})
			.join('');
	}

	function selectTag(pill) {
		var slug = pill.getAttribute('data-tag');
		setPressed(pill);
		if (slug === 'all' || !results || !categoryId) {
			// "All" (or no category id): let the link do its job — the
			// category archive itself, a full reload.
			return;
		}
		fetch('/wp-json/wp/v2/tags?slug=' + encodeURIComponent(slug))
			.then(function (res) {
				return res.json();
			})
			.then(function (tags) {
				if (!tags.length) {
					throw new Error('tag not found');
				}
				return fetch(
					'/wp-json/wp/v2/posts?per_page=10&categories=' +
						encodeURIComponent(categoryId) +
						'&tags=' +
						tags[0].id
				);
			})
			.then(function (res) {
				return res.json();
			})
			.then(function (posts) {
				renderPosts(posts);
			})
			.catch(function () {
				// Degrade to the plain tag-archive link.
				window.location.href = pill.getAttribute('href');
			});
	}

	pills.forEach(function (pill) {
		pill.addEventListener('click', function (event) {
			var slug = pill.getAttribute('data-tag');
			if (slug === 'all' || !results || !categoryId) {
				return; // Let the link navigate normally.
			}
			event.preventDefault();
			selectTag(pill);
		});
	});
})();
