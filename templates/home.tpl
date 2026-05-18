{extends file="layout.tpl"}

{block name="title"}Главная — {$siteName}{/block}

{block name="content"}
    {foreach $categories as $category}
        <section class="category-section">
            <div class="category-section__header">
                <div>
                    <h2 class="category-section__title">{$category.name}</h2>
                    {if $category.description}
                        <p class="category-section__desc">{$category.description}</p>
                    {/if}
                </div>
                <a href="/category/{$category.slug}" class="btn btn--outline">Все статьи</a>
            </div>

            {if $category.posts}
                <div class="posts-grid">
                    {foreach $category.posts as $post}
                        <article class="post-card">
                            {if $post.image}
                                <a href="/post/{$post.slug}" class="post-card__img-wrap">
                                    <img src="{$post.image}" alt="{$post.title}" class="post-card__img" loading="lazy">
                                </a>
                            {/if}
                            <div class="post-card__body">
                                <h3 class="post-card__title">
                                    <a href="/post/{$post.slug}">{$post.title}</a>
                                </h3>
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
            {/if}
        </section>
    {foreachelse}
        <p class="empty-state">Статей пока нет.</p>
    {/foreach}
{/block}
