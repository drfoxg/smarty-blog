<div class="post-card">
    {if $post.image}
        <img src="{$post.image}" alt="{$post.title}" class="post-card__image" loading="lazy">
    {else}
        <div class="post-card__image post-card__image--placeholder"></div>
    {/if}

    <div class="post-card__body">
        <h3 class="post-card__title">
            <a href="/post/{$post.id}">{$post.title}</a>
        </h3>
        <p class="post-card__description">{$post.description|truncate:150}</p>
        <div class="post-card__meta">
            <span><i class="far fa-eye"></i> {$post.views}</span>
            <span><i class="far fa-calendar"></i> {$post.created_at|date_format:"%d.%m.%Y"}</span>
        </div>
    </div>
</div>
