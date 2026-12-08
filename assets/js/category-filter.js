/**
 * Category Archive live filter.
 *
 * Interactivity API store "eichefam/filter". Pills in
 * [eichefam_top_tags] update the Query Loop in place: the script fetches
 * the current category's posts filtered by the selected tag from the
 * WordPress REST API and re-renders the results list (title, date,
 * excerpt only). Without JavaScript, pills fall back to the tag archive.
 * Selected state is dark fill + checkmark, NOT an underline.
 */
(function () {
	const root = document.querySelector('[data-wp-interactive="eichefam/filter"]');
	if (!root) {
		return;
	}
	const results = document.getElementById('eichefam-filter-results');
	const categoryId = root.getAttribute('data-category-id') || '';
	const pills = Array.from(root.querySelectorAll('[data-tag]'));

	function setPressed(active) {
		pills.forEach(function (pill) {
			const isActive = pill === active;
			pill.setAttribute('aria-pressed', isActive ? 'true' : 'false');
			const label = pill.getAttribute('data-label') || pill.textContent.replace(/^✓\s*/, '');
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
				const date = new Date(post.date).toLocaleDateString('en-US', {
					month: 'short',
					day: 'numeric',
					year: 'numeric',
				});
				const excerpt = post.excerpt && post.excerpt.rendered ? post.excerpt.rendered : '';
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

	async function selectTag(pill) {
		const slug = pill.getAttribute('data-tag');
		setPressed(pill);
		if (slug === 'all' || !results) {
			window.location.reload();
			return;
		}
		try {
			const tagRes = await fetch('/wp-json/wp/v2/tags?slug=' + encodeURIComponent(slug));
			const tags = await tagRes.json();
			if (!tags.length) {
				throw new Error('tag not found');
			}
			const url = '/wp-json/wp/v2/posts?per_page=10&categories=' + encodeURIComponent(categoryId) + '&tags=' + tags[0].id;
			const postRes = await fetch(url);
			const posts = await postRes.json();
			renderPosts(posts);
		} catch (error) {
			// Degrade to the plain tag-archive link.
			window.location.href = '/tag/' + encodeURIComponent(slug) + '/';
		}
	}

	pills.forEach(function (pill) {
		pill.addEventListener('click', function () {
			selectTag(pill);
		});
	});

	if (window.wp && window.wp.interactivity) {
		const { store } = window.wp.interactivity;
		store('eichefam/filter', {
			state: {
				get isAll() {
					return true;
				},
				get isSelected() {
					return false;
				},
			},
			actions: {
				selectTag: function (event) {
					selectTag(event.target.closest('[data-tag]'));
				},
			},
		});
	}
})();
