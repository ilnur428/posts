{extends file="layout.tpl"}

{block name="title"}{$post.title} — {$siteName}{/block}

{block name="content"}
    <article class="post-full">
        {if $post.image}
            <div class="post-full__hero">
                <img src="{$post.image}" alt="{$post.title}" class="post-full__hero-img">
            </div>
        {/if}

        <header class="post-full__header">
            <h1 class="post-full__title">{$post.title}</h1>

            <div class="post-full__meta">
                <span class="meta-date">{$post.created_at|date_format:"%d.%m.%Y"}</span>
                <span class="meta-views">👁 {$post.views} просмотров</span>
                {if $post.categories}
                    <div class="post-full__cats">
                        {foreach $post.categories as $cat}
                            <a href="/category/{$cat.slug}" class="tag">{$cat.name}</a>
                        {/foreach}
                    </div>
                {/if}
            </div>

            {if $post.description}
                <p class="post-full__lead">{$post.description}</p>
            {/if}
        </header>

        <div class="post-full__body prose">
            {$post.body nofilter}
        </div>
    </article>

    {if $similar}
        <section class="similar-posts">
            <h2 class="similar-posts__title">Похожие статьи</h2>
            <div class="posts-grid posts-grid--3">
                {foreach $similar as $item}
                    <article class="post-card">
                        {if $item.image}
                            <a href="/post/{$item.slug}" class="post-card__img-wrap">
                                <img src="{$item.image}" alt="{$item.title}" class="post-card__img" loading="lazy">
                            </a>
                        {/if}
                        <div class="post-card__body">
                            <h3 class="post-card__title">
                                <a href="/post/{$item.slug}">{$item.title}</a>
                            </h3>
                            {if $item.description}
                                <p class="post-card__desc">{$item.description|truncate:100}</p>
                            {/if}
                            <div class="post-card__meta">
                                <span class="meta-date">{$item.created_at|date_format:"%d.%m.%Y"}</span>
                                <span class="meta-views">👁 {$item.views}</span>
                            </div>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
