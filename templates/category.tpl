{extends file="layout.tpl"}

{block name="title"}{$category.name} — {$siteName}{/block}

{block name="content"}
    <div class="page-header">
        <h1 class="page-header__title">{$category.name}</h1>
        {if $category.description}
            <p class="page-header__desc">{$category.description}</p>
        {/if}
    </div>

    <div class="toolbar">
        <span class="toolbar__label">Сортировка:</span>
        <div class="sort-links">
            <a href="?sort=date&page=1"
               class="sort-link{if $sort === 'date'} sort-link--active{/if}">По дате</a>
            <a href="?sort=views&page=1"
               class="sort-link{if $sort === 'views'} sort-link--active{/if}">По просмотрам</a>
        </div>
    </div>

    {if $posts}
        <div class="posts-grid">
            {foreach $posts as $post}
                <article class="post-card">
                    {if $post.image}
                        <a href="/post/{$post.slug}" class="post-card__img-wrap">
                            <img src="{$post.image}" alt="{$post.title}" class="post-card__img" loading="lazy">
                        </a>
                    {/if}
                    <div class="post-card__body">
                        <h2 class="post-card__title">
                            <a href="/post/{$post.slug}">{$post.title}</a>
                        </h2>
                        {if $post.description}
                            <p class="post-card__desc">{$post.description|truncate:120}</p>
                        {/if}
                        <div class="post-card__meta">
                            <span class="meta-date">{$post.created_at|date_format:"%d.%m.%Y"}</span>
                            <span class="meta-views">👁 {$post.views}</span>
                        </div>
                    </div>
                </article>
            {/foreach}
        </div>

        {if $pagination->totalPages > 1}
            <nav class="pagination" aria-label="Страницы">
                {if $pagination->hasPrev()}
                    <a href="?sort={$sort}&page={$pagination->prevPage()}" class="pagination__btn">&laquo; Назад</a>
                {/if}

                {foreach $pagination->pages() as $p}
                    {if $p == $pagination->currentPage}
                        <span class="pagination__btn pagination__btn--active">{$p}</span>
                    {else}
                        <a href="?sort={$sort}&page={$p}" class="pagination__btn">{$p}</a>
                    {/if}
                {/foreach}

                {if $pagination->hasNext()}
                    <a href="?sort={$sort}&page={$pagination->nextPage()}" class="pagination__btn">Вперёд &raquo;</a>
                {/if}
            </nav>
        {/if}
    {else}
        <p class="empty-state">В этой категории пока нет статей.</p>
    {/if}
{/block}
