<?php
/*
    Template Name: 笔记模板
    Template Post Type: post, notes
*/
    global $src_cdn, $img_cdn;
?>
<!DOCTYPE html>
<html lang="zh-CN" class="<?php echo $theme_mode = theme_mode(true); ?>">
<head>
    <?php get_head(); ?>
    <link type="text/css" rel="stylesheet" href="<?php echo $src_cdn; ?>/style/n.css?1v=<?php echo get_theme_info(); ?>" />
    <link type="text/css" rel="stylesheet" href="<?php echo $src_cdn; ?>/style/highlight/agate.m.css" />
    <link type="text/css" rel="stylesheet" href="<?php echo $src_cdn; ?>/style/fancybox.css" />
    <style>
        details {
            /*margin: auto;*/
            /*padding: 10px 15px;*/
            /*border-left: 3px solid var(--preset-6a);*/
            /*box-sizing: border-box;*/
        }
        details > summary {
            /*color: var(--preset-5a);*/
            font-weight: bold;
            /*opacity: .8;*/
        }
        .article_index {
            position: sticky!important;
        }
	    figure .wp-block-gallery figcaption{max-width:66%;}
        figure{
            text-align: left;
            /*float:left;*/
            /*float: right;*/
            /*margin-left: 25px;*/
        }
	    .in_dex li.child{margin-left: 15px!important;}
	    .content, .bg h1 {
	        font-family: 'Source Han Serif SC','Source Han Serif','source-han-serif-sc',"Noto Serif",'PT Serif','SongTi SC',serif;
	    }
	    .bg h1 {
	        max-width: 15em;
	    }
	    .bg h1 a{
	        animation-duration: 1.5s;
            /*filter: none;*/
            /*width: 100%;*/
            /*height: 68%;*/
            /*position: absolute;*/
            /*bottom: 0;*/
            /*left: 0;*/
            /*z-index: -1;*/
            /*text-decoration: underline wavy;*/
            /*text-decoration-color: var(--theme-color);*/
            /* text-underline-offset: 3px;*/
            /*background: linear-gradient(transparent, var(--theme-color)) no-repeat left 97%/0 30%;*/
            background-size: 100% 38%;
            /*background-size: 100% 52%;*/
	    }
	    figure.wp-block-gallery > figure{
	        /*min-height: 222px;*/
	        width: inherit;
	        /*min-height: inherit;*/
	    }
	    figure.wp-block-gallery > figure {
	        margin: 4px 5px;
	    }
	    figure.wp-block-gallery{
	        margin: 0;
	        /*max-width: 88%;*/
	        width: 100%;
	        flex-wrap: nowrap;
	        /*justify-content: start;*/
	    }
	    /***  extras  ***/
	    .win-content {
	        background: linear-gradient(90deg, var(--mirror-start) 0, var(--mirror-end));
            background: -webkit-linear-gradient(150deg, var(--mirror-start) 0, var(--mirror-end));
            /*max-width: 1024px;*/
            /*** !Perfomance Issue  ***/
	        /*background: rgb(255 255 255 / 95%);*/
            /*backdrop-filter: blur(15px);*/
            /*-webkit-backdrop-filter: blur(15px);*/
            border: 2px solid white;
	    }
	    body.dark .win-content {
	        border-color: transparent;
	    }
	    .hljs {
	        background: var(--preset-3a);
	    }
	    .hljs ul li:hover {
	        background: var(--preset-2bs);
	    }
	    body.dark .v .vlist .vcard .vcontent p {
            color: var(--preset-9);
	    }
	    .v .vlist .vcard .vcontent p {
            color: var(--preset-6);
	    }
	    .win-content {
	        border-radius: calc(var(--radius) * 2);
	    }
	    /*body.dark .v .vlist .vcard:hover {*/
	    /*    background: var(--preset-3a);*/
	    /*}*/
	    /*body.dark .v .vlist .vcard .vquote .vcard:hover {*/
	    /*    background: var(--preset-4a)!important;*/
	    /*}*/
	    /*#comment-barrage-container .barrage-item {*/
	    /*    opacity: .75;*/
	    /*}*/
	    /*.win-top {*/
	    /*    z-index: 3;*/
	    /*}*/
	    .win-content article table {
            min-width: 58%;
            /*max-width: 88%;*/
            width: auto;
	    }
	    .win-content article table tr th {
	        line-height: 2em;
	    }
	    body.dark .win-content article table td {
            border-color: var(--preset-4b);
	    }
	    .win-content article table td {
            font-size: var(--min-size-rem);
            border-color: var(--preset-e);
	    }
	    .win-content article h2 {
	        margin-top: 2.5rem;
            margin-bottom: 1.5rem;
	    }
    </style>
</head>
<body class="<?php echo $theme_mode; ?>">
    <div class="content-all">
        <div class="win-top bg" style="background: url(<?php $pid=$post->ID;echo get_postimg(0,$pid,true); ?>) center center /cover;">
            <header>
                <nav id="tipson" class="ajaxloadon">
                    <?php get_header(); ?>
                </nav>
            </header>
            <em class="digital_mask" style="background: url(<?php echo $img_cdn; ?>/images/svg/digital_mask.svg)"></em>
            <h1><a href="javascript:;" rel="nofollow"><?php the_title(); ?></a><!--<span></span>--></h1>
            <?php 
                // issue: white-block onload page
                if (get_option('site_comment_barrage')) echo do_shortcode('[comment_barrage row=6 max=12 speed pid='.$post->ID.' thoughtful ai excludes]');
            ?>
        </div>
        <div class="content-all-windows">
            <div class="win-nav-content">
                <div class="win-content">
                    <article class="news-article-container">
                        <div class="infos">
                            <span id="classify">
                                <?php echo get_tag_list($pid, 5); ?>
                            </span>
                            <span id="view"><?php setPostViews($pid);echo getPostViews($pid); ?>°C </span>
                            <span id="date"><i class="icom"></i> <?php the_time('d-m-Y'); ?> </span>
                            <?php if(get_option('site_not_ai_switcher') && get_post_meta($pid, "post_rights", true) != 'AI创作') global $img_cdn;echo '<span><a href="//notbyai.fyi" target="_blank" rel="nofollow"><img src="'.$img_cdn.'/images/svg/not-by-ai.svg" alt="notbyai" style="height: 15px;filter:invert(0.5);margin: auto 5px;border-radius: 0;"></a></span>'; ?>
                            <span id="slider"></span>
                        </div>
                        <sup>最近更新于：<?php echo $post->post_modified; ?></sup>
                        <div class="content">
                            <?php 
                                the_content();
                                $ps = get_post_meta($pid, "post_feeling", true);
                                if ($ps) {
                                    $weblog = get_cat_by_template('weblog');
                                    $download = get_cat_by_template('download');
                                    if(in_category($weblog->slug, $pid) || in_category($download->slug, $pid)) echo do_shortcode('[custom_title title="Ps." statu]').'<p>'.$ps.'</p>';
                                }
                            ?>
                        </div>
                        <br />
                        <?php dual_data_comments();  //DO NOT INCLUDE AFTER CALLING comments_template, cause fatal error,called twice?>
                    </article>
                </div>
            </div>
        </div>
        <footer class="masks">
            <?php get_footer(); ?>
        </footer>
    </div>
    <?php get_foot(); ?>
    <!-- plugins -->
    <script>
        const codeblock = document.querySelectorAll("pre code");
        if(codeblock.length>=1){
			new Promise(function(resolve,reject){
        	    dynamicLoad('<?php echo $src_cdn; ?>/js/highlight/highlight.pack.js', function(){
        	        hljs ? resolve(hljs) : reject('highlight err.');
        	    });
			}).then(function(res){
                // initilize highlight.js
                res.initHighlightingOnLoad();
                // code copy support
                const content = document.querySelector('.content'),
                      text = document.createElement('textarea'),
                      codeLoop = function(callback){
                          for(let i=0,codeLen=codeblock.length;i<codeLen;i++){
                              if(callback&&typeof callback=='function') callback(i); //callback.apply(this, arguments);
                          }
                      },
                      copied = 'copied';
                codeLoop(function(i){
                    const each_code = codeblock[i];
                    each_code.innerHTML = "<ul><li>" +each_code.innerHTML.replace(/\n/g,"\n</li><li>") +"\n</li></ul><span class='copy_btn' title='复制当前代码块'></span>"; //each_code.innerHTML.replace(/\n/g,"\n") +"\n<span class='copy_btn'></span>"
                });
                text.classList.add('copy_area');
                document.body.appendChild(text);
                bindEventClick(content, 'copy_btn', function(t){
                    const tp = t.parentNode;
                    if(tp.classList.contains(copied)) return;
                    codeLoop(function(i){
                        codeblock[i].classList.remove(copied);
                    });
                    tp.classList.add(copied);
                    text.value = tp.querySelector('ul').innerText.replace(/\n\n/g,"\n");
                    text.select(); //.setSelectionRange(0,text.value.length);
                    document.execCommand('copy');
                    // console.log(text.value);
                });
			}).catch(function(err){
			    console.log(err);
			});
        }
    </script>
</body></html>