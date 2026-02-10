{extends file="layouts/base.tpl"}

{block name="content"}
<div class="container">
    <article class="single-post">
        <div class="post-header">
            <h1>{$post.title}</h1>

            <div class="post-meta-large">
                <span><i class="far fa-calendar"></i> {$post.created_at|date_format:"%d.%m.%Y"}</span>
                <span><i class="far fa-eye"></i> {$post.views} просмотров</span>
            </div>

            {if $post.category_names}
                <div class="post-categories">
                    {foreach $post.category_names as $catName}
                        <a href="/category/{$post.category_ids[$catName@index]}" class="category-tag">
                            {$catName}
                        </a>
                    {/foreach}
                </div>
            {/if}
        </div>

        {if $post.image}
            <img src="{$post.image}" alt="{$post.title}" class="post-image">
        {/if}

        <div class="post-description">
            <p>{$post.description}</p>
        </div>

        <div class="post-content">
            {$post.content}
        </div>
    </article>

    {if $similarPosts}
        <section class="similar-posts">
            <h2>Похожие статьи</h2>
            <div class="posts-grid posts-grid--3">
                {foreach $similarPosts as $post}
                    {include file="components/post-card.tpl" post=$post}
                {/foreach}
            </div>
        </section>
    {/if}
</div>
{/block}
