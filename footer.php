<?php
    global $lazysrc, $cat, $src_cdn, $img_cdn;
    //计算版权时间，直接在footer使用会引发没有内容的notes子分类无法显示
    function get_copyright(){
        $year = gmdate('Y', time() + 3600*8);//date('Y');
        $begain = get_option('site_begain');
        if ($begain && $begain<$year) echo $begain . "-";
        return $year;
    }
?>
<!--<div class="grid"></div>-->
<div class="footer-all">
    <div class="footer-detector" id="end-news-all">
        <span id="end-end">END</span>
        <span id="end-obj" class="magnetics" data-magnet-scale="1" data-magnet-step=""><?php echo(current_slug(true, $cat, $post)); ?></span>
    </div>
    <div class="container">
      <div id="footer-support-board">
        <div class="marquee-container">
        <div class="marquee-track" id="supports-txt">
            <div class="marquee-content">
                <?php 
                    $blogdesc = get_bloginfo('description');
                    $supports = get_option('site_support', $blogdesc);
                    $support_splite = explode('|', $supports);
                    $support_counts = 0;
                    // echo '<q>'.$supports.'</q><b>'.$blogdesc.'</b>';
                    foreach ($support_splite as $support) {
                        $support_counts++;
                        echo '<i>' . $support . '</i>';
                    }
                ?>
            </div>
            <div class="marquee-content" aria-hidden="true">
                <?php 
                    foreach ($support_splite as $support) {
                        $support_counts++;
                        echo '<i>' . $support . '</i>';
                    }
                ?>
            </div>
            <style>
                /* 无缝无限循环 */ 
                @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
                .marquee { width: 100%; overflow: hidden; } 
                .marquee-track { display: flex; width: max-content; animation: marquee <?php echo $support_counts * 5; ?>s linear infinite; }
                .marquee-content { display: flex; align-items: center; flex-shrink: 0; /*gap: 50px; padding-right: 50px;*/ }
                @keyframes gridFlow {
                    0% {
                        background-position: 0px 0px;
                    }
                    100% {
                        background-position: 100% 100%;
                    }
                }
                body.dark .footer-all .marquee-container:before {
                    background: linear-gradient(90deg, var(--preset-3b) 5%, transparent 40%, transparent 60%, var(--preset-3b) 95%);
                }
                .footer-all .marquee-container:before {
                    content: '';
                    width: 100%;
                    height: 100%;
                    display: block;
                    background: linear-gradient(90deg, var(--preset-f) 5%, transparent 30%, transparent 70%, var(--preset-f) 95%);
                    position: absolute;
                    top: 0;
                    left: 0;
                    z-index: 1;
                    /*pointer-events: none;*/
                }
                .footer-all .container {
                    background: var(--mirror);
                }
                #footer-support-board {
                    overflow: hidden;
                    color: var(--preset-5a);
                    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32' width='8' height='8' fill='none' stroke='rgb(255 255 255 / 0.1)'%3e%3cpath d='M0 .5H31.5V32'/%3e%3c/svg%3e");
                    background-size: 15px 15px;
                    animation: <?php echo $support_counts * 2; ?>s linear 0s infinite normal none running gridFlow;
                }
@keyframes alarmLamp_bar_before {
    /* ===== 模式1：经典交错闪（红色闪6次，占30%） ===== */
    /* 红色闪6次，每次间隔1.67% */
    0%, 1.67%, 3.34%, 5.01%, 6.68%, 8.35% { opacity: 1; }
    0.835%, 2.505%, 4.175%, 5.845%, 7.515%, 9.185% { opacity: 0.15; }
    /* 红色保持熄灭，让蓝色闪 */
    10%, 30% { opacity: 0.15; }

    /* ===== 模式2：双脉冲爆闪（红蓝同步闪5次，占60%） ===== */
    /* 从30%开始，到60%结束，每次闪灭间隔3% */
    30% { opacity: 1; }                         /* 第1次闪 */
    33% { opacity: 0.15; }                       /* 第1次灭 */
    36% { opacity: 1; }                         /* 第2次闪 */
    39% { opacity: 0.15; }                       /* 第2次灭 */
    42% { opacity: 1; }                         /* 第3次闪 */
    45% { opacity: 0.15; }                       /* 第3次灭 */
    48% { opacity: 1; }                         /* 第4次闪 */
    51% { opacity: 0.15; }                       /* 第4次灭 */
    54% { opacity: 1; }                         /* 第5次闪 */
    57% { opacity: 0.15; }                       /* 第5次灭 */
    /* 长灭到模式3（57%~66.67%） */
    57%, 66.67% { opacity: 0.15; }

    /* ===== 模式3：原始急速交替（完全保持原样，66.67%~100%） ===== */
    66.67% { opacity: 0.15; }
    68% { opacity: 0.15; }
    69.33% { opacity: 0.15; }
    70.67% { opacity: 0.15; }
    72% { opacity: 0.15; }
    73.33% { opacity: 0.15; }
    74.67% { opacity: 0.15; }
    76% { opacity: 0.15; }

    67.33% { opacity: 1; }
    68.67% { opacity: 1; }
    70% { opacity: 1; }
    71.33% { opacity: 1; }
    72.67% { opacity: 1; }
    74% { opacity: 1; }
    75.33% { opacity: 1; }

    83.33% { opacity: 0.15; }

    86.67% { opacity: 1; }
    87.33% { opacity: 1; }

    87% { opacity: 0.15; }

    90% { opacity: 0.15; }
    93.67% { opacity: 0.15; }
    96.67% { opacity: 0.15; }

    93.33% { opacity: 1; }
    94% { opacity: 1; }
    100% { opacity: 1; }
}

@keyframes alarmLamp_bar_after {
    /* ===== 模式1：经典交错闪（蓝色闪6次，占30%） ===== */
    0%, 10% { opacity: 0.15; }
    11.67% { opacity: 1; }                      /* 第1次闪 */
    12.505% { opacity: 0.15; }                   /* 第1次灭 */
    13.34% { opacity: 1; }                      /* 第2次闪 */
    14.175% { opacity: 0.15; }                   /* 第2次灭 */
    15.01% { opacity: 1; }                      /* 第3次闪 */
    15.845% { opacity: 0.15; }                   /* 第3次灭 */
    16.68% { opacity: 1; }                      /* 第4次闪 */
    17.515% { opacity: 0.15; }                   /* 第4次灭 */
    18.35% { opacity: 1; }                      /* 第5次闪 */
    19.185% { opacity: 0.15; }                   /* 第5次灭 */
    20.02% { opacity: 1; }                      /* 第6次闪 */
    20.855% { opacity: 0.15; }                   /* 第6次灭 */
    30% { opacity: 0.15; }

    /* ===== 模式2：双脉冲爆闪（蓝红同步闪5次，占60%） ===== */
    30% { opacity: 1; }
    33% { opacity: 0.15; }
    36% { opacity: 1; }
    39% { opacity: 0.15; }
    42% { opacity: 1; }
    45% { opacity: 0.15; }
    48% { opacity: 1; }
    51% { opacity: 0.15; }
    54% { opacity: 1; }
    57% { opacity: 0.15; }
    57%, 66.67% { opacity: 0.15; }

    /* ===== 模式3：原始急速交替（蓝色，完全保持原样） ===== */
    66.67% { opacity: 0.15; }
    76% { opacity: 0.15; }
    77.33% { opacity: 0.15; }
    78.67% { opacity: 0.15; }
    79.67% { opacity: 0.15; }
    80.67% { opacity: 0.15; }
    82% { opacity: 0.15; }
    83.33% { opacity: 0.15; }
    84.67% { opacity: 0.15; }
    86% { opacity: 0.15; }
    86.67% { opacity: 0.15; }
    90.33% { opacity: 0.15; }
    93.33% { opacity: 0.15; }
    97% { opacity: 0.15; }
    100% { opacity: 0.15; }

    76.67% { opacity: 1; }
    78% { opacity: 1; }
    79.33% { opacity: 1; }
    80% { opacity: 1; }
    81.33% { opacity: 1; }
    82.67% { opacity: 1; }
    84% { opacity: 1; }
    85.33% { opacity: 1; }
    90% { opacity: 1; }
    90.67% { opacity: 1; }
    96.67% { opacity: 1; }
    97.33% { opacity: 1; }
}
            </style>
        </div>
        </div>
      </div>
      <div id="footer-contact-way">
        <ol class="footer-ul">
          <div class="footer-contact-left">
            <div class="footer-left flexboxes">
              <ul class="footer-recommend">
                <h2>近期更新</h2>
                <div class="recently">
                    <?php
                        $post_per = get_option('site_per_posts', get_option('posts_per_page'));
                        $query_array = array('cat' => [get_option('site_bottom_recent_cat')], 'posts_per_page' => $post_per, 'order' => 'DESC', 'orderby' => 'date');
                        $current_month = date('Ym');
                        $left_query = new WP_Query(array_filter($query_array));
                        $left_count = 0;
                        while ($left_query->have_posts()):
                            $left_query->the_post();
                            $post_orderby = get_post_meta($post->ID, "post_orderby", true);
                            $left_count++;
                    ?>
                            <li class="<?php if($post_orderby>1) echo 'topset'; ?>" title="<?php the_title(); ?>">
                                <a href="<?php the_permalink(); ?>" target="_blank">
                                    <em><?php the_title(); ?></em>
                                    <?php 
                                        $comments_all = get_comments(array(
                                            'post_id' => $post->ID,
                                            'count'  => true,
                                            'parent'  => 0  // top comments only
                                        ));
                                        // print_r($comments_all);
                                        if ($comments_all >= 15) { //$post->comment_count
                                            echo '<sup id="hot">Hot</sup>';
                                        } elseif ($left_count <= 3) {
                                            if(date('Ym',strtotime($post->post_date))==$current_month) echo '<sup id="new">new</sup>';
                                        }
                                    ?>
                                </a>
                            </li>
                    <?php
                        endwhile;
                        wp_reset_query();
                    ?>
                </div>
              </ul>
              <ul class="footer-quickway" id="comments">
                <h2>最新评论</h2>
                <?php
                    $baas = get_option('site_leancloud_switcher');
                    $third_cmt = get_option('site_third_comments');
                    if ($third_cmt=='Valine') {    // 全站加载
                ?>
                        <script src="<?php echo $src_cdn;//custom_cdn_src(0,1);// ?>/js/Valine/Valine.m.js?v=<?php echo get_theme_info(); ?>"></script>
                <?php
                        if (!$baas) echo '<script src="' . $src_cdn . '/js/leancloud/av-min.js?v=footcall"></script>';
                	    $root_path = custom_cdn_src('default', true);
            	        $plugin_path = $root_path.'/plugin';
                	    $cf_turnstile_valine = get_cf_turnstile($third_cmt);
            	        if ($cf_turnstile_valine) the_cf_turnstile();
                ?>
                        <script type="text/javascript">
                            // asyncLoad('', function() {
                            // });
                		    new Valine({
                            	el: '#vcomments',
                            	appId: '<?php echo get_option('site_leancloud_appid') ?>',
                            	appKey: '<?php echo get_option('site_leancloud_appkey') ?>',
                            	serverURLs: '<?php echo get_option('site_leancloud_server') ?>',
                            	pageSize: '<?php echo get_option('comments_per_page',15) ?>',
                            	listSize: '<?php echo get_option('site_per_posts', 5) ?>',
                            	notify: false,
                            	verify: false,
                            	visitor: false,
                            // 	recordIP: true,  // ad case
                            	placeholder: '快来玩右下角的“涂鸦画板”！',
                            	<?php
                        	        $comments_blackList = get_option("site_comment_blacklists");
                            	    echo $cf_turnstile_valine ? 'defender: `<div id="widget-container"></div>`,' . PHP_EOL : 'defender: "",' . PHP_EOL; // class="cf-turnstile" data-sitekey="'. get_option('site_cloudflare_turnstile_sitekey') . '" data-language="cn" data-theme="' . theme_mode(true) . '" data-size="flexible" data-callback="onTurnstileSuccess" data-error-callback="onTurnstileError" data-expired-callback="onTurnstileExpired"
                            	    echo get_option('site_cdn_switcher') ? 'imgCdn: "'.$img_cdn.'",' . PHP_EOL . ' srcCdn: "'.$src_cdn.'",' . PHP_EOL . ' apiCdn: "'.$plugin_path.'",' . PHP_EOL : 'rootPath: "'.$root_path.'",' . PHP_EOL;
                            	    echo get_option('site_lazyload_switcher') ? 'lazyLoad: true,' . PHP_EOL : 'lazyLoad: false,' . PHP_EOL;
                        	        echo get_option("site_wpwx_notify_switcher") ? 'wxNotify: true,' . PHP_EOL : 'wxNotify: false,' . PHP_EOL;
                        	        echo $comments_blackList ? 'blackList: "' . urlencode(trim($comments_blackList)) . '",' . PHP_EOL : 'blackList: "",' . PHP_EOL;
                        	        echo get_option("site_comment_blockoutside") ? 'ipForbidden: true,' . PHP_EOL : 'ipForbidden: false,' . PHP_EOL;
                            	?>
                            	pushPlus: <?php echo get_option('site_comment_pushplus') ? "'".get_option('site_comment_pushplus')."'" : 'false'; ?>,
                            	serverChan: <?php echo get_option('site_comment_serverchan') ? "'".get_option('site_comment_serverchan')."'" : 'false'; ?>,
                            	adminAjax: '<?php echo admin_url('admin-ajax.php'); ?>',
                            	adminMd5: '<?php echo md5(strtolower(get_bloginfo('admin_email'))); ?>',
                            	avatarCdn: '<?php echo get_option("site_avatar_mirror").'avatar/'; ?>',
                            	avatarApi: '<?php echo $plugin_path.'/gravatar.php?jump=0&email='; ?>',
                            	posterImg: '<?php echo get_postimg(0, $post->ID, true); ?>',
                            });
                            
                            // reply at current floor
                            const vcomments = document.querySelector("#vcomments");
                            if(vcomments) {
                                const vwraps = vcomments.querySelectorAll(".vwrap"),
                                      vsubmit = vcomments.querySelector(".vsubmit"),
                                      origin_wrap = vwraps[0]; // origin_bak = document.importNode(origin_wrap, true),
                                // origin_wrap.querySelector("textarea").setAttribute('autofocus',true);
                                bindEventClick(vcomments, 'vat', function(t) {
                                <?php
                                    if ($cf_turnstile_valine) {
                                ?>
                                    if (!vsubmit.dataset.token) {
                                        alert('等待 turnstile 验证...');
                                        // vcomments.querySelector("textarea").focus();
                                        return;
                                    }
                                <?php
                                    }
                                ?>
                                    // document.querySelector('.cf-turnstile').remove(); //classList.add('hide');
                                    const adopt_node = document.adoptNode(origin_wrap);
                                    if (!t.classList.contains('reply')) {
                                        const vats = vcomments.querySelectorAll(".vat"),
                                              vpar = getParByCls(t, 'vh');
                                        for(let i=0,vatsLen=vats.length;i<vatsLen;i++){
                                            vats[i].classList.remove('reply');
                                            vats[i].innerText = "回复";
                                        }
                                        t.classList.add('reply');
                                        t.innerText = "取消回复";
                                        vpar.appendChild(adopt_node);
                                        //.. vpar.querySelector("textarea")
                                        var delay_focus = setTimeout(()=>{
                                            adopt_node.querySelector("textarea").focus();
                                            clearTimeout(delay_focus);
                                            delay_focus = null;
                                        }, 100);
                                    } else {
                                        t.classList.remove('reply');
                                        t.innerText = "回复";
                                        vcomments.insertBefore(adopt_node, vcomments.querySelector(".vinfo"));  // reverse origin_bak
                                    }
                                });
                            }
                        </script>
                <?php
                    } elseif ($third_cmt=='Twikoo') {
                        $third_twikoo = get_option('site_twikoo_version');
                ?>
                        <script src="<?php echo $third_twikoo ? $third_twikoo : $src_cdn . '/js/Twikoo/twikoo.min.js'; ?>"></script>
                        <script>
                            twikoo.init({
                                envId: '<?php echo $twikoo_envid = get_option('site_twikoo_envid'); ?>',
                                el: '#tcomment',
                            });
                            const comment_count = document.querySelectorAll('.valine-comment-count'),
                                  comments_list = document.querySelector('#comments');
                            if (comment_count) {
                                var count_array = [];
                                for(let i=0,ccLen=comment_count.length;i<ccLen;i++){
                                    count_array.push(comment_count[i].dataset.xid);//getAttribute('data-xid'));
                                }
                                twikoo.getCommentsCount({
                                        envId: '<?php echo get_option('site_twikoo_envid'); ?>', // 环境 ID
                                        urls: count_array,
                                        includeReply: false // 评论数是否包括回复，默认：false
                                    }).then(function (res) {
                                        for(let i=0,resLen=res.length;i<resLen;i++){
                                            comment_count[i].innerHTML = `${res[i].count}`;
                                        }
                                    }).catch(function (err) {
                                        console.error(err);
                                });
                            };
                            if (comments_list) {
                                twikoo.getRecentComments({
                                    envId: "<?php echo $twikoo_envid; ?>", // 环境 ID
                                    pageSize: <?php echo $post_per; ?>, // 获取多少条，默认：5，最大：100
                                    includeReply: true // 是否包括最新回复，默认：true
                                })
                                .then(function (res) {
                                    for(let i=0,resLen=res.length;i<resLen;i++){
                                        // console.log(res[i]);
                                        let each = res[i];
                                        comments_list.innerHTML += `<a href="${each.url}#${each.id}" target="_blank" rel="nofollow"><em title="${each.commentText}">${each.nick}：${each.commentText}</em></a>`;
                                    }
                                })
                                .catch(function (err) {
                                    console.error(err);
                                });
                            }
                        </script>
                        <style>
                            .twikoo{color: var(--preset-9)}
                            .twikoo{text-align: left!important;color: var(--preset-3a);width: 100%;}
                            .twikoo a{color: inherit;opacity: .75}
                            .twikoo img{margin: auto!important;}
                            .twikoo span{/*width: auto!important;*/margin-top: 0!important;/*display:inline-block*/}
                            .twikoo textarea{min-height:125px!important;}
                            .tk-comments-container{min-height: auto!important;}
                            .tk-extras{font-size: 12px}
                        </style>
                <?php
                    } else {
                ?>
                        <!--<script src="<?php echo custom_cdn_src(0,1);//$src_cdn;// ?>/js/Valine/valine.js?v=<?php echo get_theme_info(); ?>"></script>-->
                <?php
                        $comments = get_comments(
                            array(
                                'number' => $post_per, //get_option('posts_per_page')
                                'order'   => get_option('comment_order'),
                                'orderby' => 'comment_date_gmt',
                                'status' => 'approve'  // 仅输出已通过审核的评论数量
                            )
                        );
                        // https://www.boke8.net/wordpress-function-get-comments.html
                        foreach ($comments as $each) {
                            $id = $each->comment_ID;
                            $parent = $each->comment_parent;
                            $content = filter_private_comment_content($each->comment_content, $each, true); //$each->comment_content
                            if ($parent > 0) $content = '<span data-href="#comment-' . $parent . '">@'. get_comment_author($parent) . '</span> , ' . $content;
                            // filter image&canvas
                            $content = comment_strip_tags($content);;
                ?>
                            <li>
                                <a href="<?php echo get_permalink($each->comment_post_ID)."#comment-".$id; ?>" target="_blank" rel="nofollow">
                                    <em title="<?php echo $content; ?>"><?php echo $each->comment_author .' : '. $content ?></em>
                                </a>
                            </li>
                <?php
                        }
                    }
                ?>
              </ul>
            </div>
            <div class="footer-right">
              <ul class="footer-contact">
                <h2>找到我</h2>
                <li class="contactBox">
                    <a href="<?php bloginfo('rss2_url'); ?>" target="_blank" rel="nofollow" aria-label="rss">
                        <span class="contact-icons" id="icon-rss">
                            <i class="icom"></i>
                        </span>
                    </a>
                    <?php
                        $weibo = get_option('site_contact_weibo');
                        if($weibo){
                            echo '<a href="'.$weibo.'" target="_blank" rel="nofollow" aria-label="weibo"><span class="contact-icons" id="icon-weibo"><i class="icom"></i></span></a>';
                        }
                    ?>
                    <a href="javascript:void(0)" target="_self" rel="nofollow" aria-label="wechat">
                        <span class="contact-icons" id="icon-wechat">
                            <i class="icom"></i>
                        </span>
                        <span class="preview"><?php
                            echo '<img src="'.get_option('site_contact_wechat').'" alt="wechat" />';?>
                        </span>
                    </a>
                    <a href="mailto:<?php echo get_option('site_contact_email') ?>" target="_blank" rel="nofollow" aria-label="email">
                        <span class="contact-icons" id="icon-mail">
                            <i class="icom"></i>
                        </span>
                    </a>
                    <a href="<?php echo get_option('site_contact_bilibili') ?>" target="_blank" rel="nofollow" aria-label="bilibili">
                        <span class="contact-icons" id="icon-bilibili">
                            <i class="BBFontIcons"></i>
                        </span>
                    </a>
                    <a href="<?php echo get_option('site_contact_music') ?>" target="_blank" rel="nofollow" aria-label="music">
                        <span class="contact-icons" id="icon-netease">
                            <i class="BBFontIcons"></i>
                        </span>
                    </a>
                <?php
                    $github = get_option('site_contact_github');
                    $steam = get_option('site_contact_steam');
                    $twitter = get_option('site_contact_twitter');
                    if($github){ ?>
                      <a href="<?php echo $github ?>" target="_blank" rel="nofollow" aria-label="github">
                        <span class="contact-icons" id="icon-github">
                          <i class="icom"></i>
                        </span>
                      </a>
                <?php }if($twitter){ ?>
                      <a href="<?php echo $twitter ?>" target="_blank" rel="nofollow" aria-label="twitter">
                        <span class="contact-icons" id="icon-twitter">
                          <i class="icom"></i>
                        </span>
                      </a>
                <?php };if($steam){ ?>
                      <a href="<?php echo $steam ?>" target="_blank" rel="nofollow" aria-label="steam">
                        <span class="contact-icons" id="icon-steam">
                          <i class="icom"></i>
                        </span>
                      </a>
                <?php }; ?>
                </li>
                <li class="rcmdBrowser">
                  <p>最佳浏览体验<br/>推荐浏览器：</p>
                  <b>
                    <a id="chrome" href="//www.google.cn/chrome/" target="_blank" rel="nofollow" title="Chrome大法好！" aria-label="chrome">Chrome</a> / <a id="edge" href="//www.microsoft.com/zh-cn/edge" target="_blank" rel="nofollow" title="新版Edge也不错~" aria-label="edge">Edge</a></b>
                </li>
                <li class="PoweredBy2B">
                  <ins> XTY Design </ins>
                  <?php site_logo(); //echo '<img class="magnetics" src="'.$img_cdn.'/images/svg/XTy_.svg" style="max-width:66px" alt="XTY Design" />'; //'.$lazysrc.' ?>
              </li>
              </ul>
              <ul class="friend_links">
                <h2>博友圈</h2>
                <li class="friendsBox">
                    <?php 
                        if($baas && strpos(get_option('site_leancloud_category'), 'category-2bfriends.php')!==false){
                    ?>
                            <script type="text/javascript"> //addAscending createdAt
                                new AV.Query("link").addDescending("updatedAt").equalTo('sitelink', 'true').find().then(result=>{
                                    for (let i=0,resLen=result.length; i<resLen;i++) {
                                        document.querySelector(".friend_links li.friendsBox").innerHTML += `<a href="${result[i].attributes.link}" class="inbox-aside magnetic" data-magnet-scale="1" target="_blank" rel="sitelink">${result[i].attributes.name}</a>`;
                                    };
                                })
                            </script>
                    <?php
                        }else{
                            $sitelink = get_site_bookmarks('sitelink', 'rand', 'DESC');
                            $sitelinks = get_site_links($sitelink, '', true);
                            if (empty($sitelink)) {
    	                        echo '<a id="more" href="javascript:;">' . $sitelinks . '</a>';
                            } else {
                                echo $sitelinks;
            	                $use_temp = get_template_bind_cat('category-2bfriends.php');
            	                $temp_link = !$use_temp->errors ? get_category_link($use_temp->term_id) : 'javascript:;';
        	                    echo '<a id="more" href="'.$temp_link.'" title="更多" target="_self" rel="" data-outdated="">  更多 </a>';
                            }
                        }
                    ?>
                </li>
              </ul>
            </div>
          </div>
        </ol>
      </div>
      <div id="footer-copyright">
        <span class="what_says">
          <ul style="text-align:left">
            <li id="copy"> ©<?php echo get_copyright(); ?> </li>
            <?php $rights=get_option('site_copyright');if($rights) echo '<li id="cc"><a href="//creativecommons.org/licenses/'.strtolower(substr($rights,strpos($rights,"-")+1)).'/4.0/" target="_blank" rel="nofollow"> '.$rights.' </a></li>'; ?>
            <li id="rights"><?php echo get_option('site_nick', get_bloginfo('name')); ?> 版权所有</li>
            <?php 
                if(get_option('site_beian_switcher')) echo '<li id="etc"><a href="//beian.miit.gov.cn/" target="_blank" rel="nofollow">'.get_option('site_beian').'</a></li>';
                $moe_beian = get_option('site_moe_beian_switcher');
                $moe_beian_num = get_option('site_moe_beian_num');
                if($moe_beian) echo '<li id="etc"><a href="//icp.gov.moe/?keyword='.$moe_beian_num.'" target="_blank" rel="nofollow"><img class="magnetic" data-magnet-scale="1" data-magnet-step="" src="//icp.gov.moe/images/ico64.png" alt="moe_beian" title="异次元之旅-跃迁" style="height: 16px;"> 萌ICP备'.$moe_beian_num.'号</a></li>';
            ?>
            <p id="supports">
                <?php 
                    if(get_option('site_monitor_switcher')) echo '<script async type="text/javascript" src="'.get_option('site_monitor').'"></script>';
                    if(get_option('site_chat_switcher')) echo '<a href="'.get_option("site_chat").'" target="_blank" title="Chat Online" rel="nofollow"><img src="'.$img_cdn.'/images/svg/tidio.svg" alt="tidio" style="height: 16px;opacity:.88;"></a>'; //'.$lazysrc.'
                    if(get_option('site_foreverblog_switcher')){
                        echo '<a href="'.get_option('site_foreverblog').'" target="_blank" rel="nofollow"><img src="'.$img_cdn.'/images/svg/foreverblog.svg" class="magnetics" data-magnet-scale="1" data-magnet-step="" alt="foreverblog" style="height: 16px;"></a>';
                        if(get_option('site_foreverblog_wormhole')){
                            // $theme = array_key_exists('theme_mode',$_COOKIE) ? $_COOKIE['theme_mode'] : false;
                            echo '<a href="//www.foreverblog.cn/go.html" target="_blank" rel="nofollow"><em class="warmhole magnetics" data-magnet-scale="1" data-magnet-step="" style="background:url('.$img_cdn.'/images/wormhole_4_tp_ez.gif) no-repeat center center /cover" title="穿梭虫洞-随机访问十年之约友链博客"></em></a>';
                        }
                    }
                    if($moe_beian && get_option('site_moe_beian_travel')) echo '<a href="//travel.moe/go.html" target="_blank" rel="nofollow"><img src="//moe.one/upload/attach/202307/89_8TEYVRKUCP79XHG.png" class="magnetics" data-magnet-scale="1" data-magnet-step="" alt="moe_beian" title="异次元之旅-跃迁" style=""></a>';
                    $server = get_option('site_server_side');
                    if($server) echo '<a href="javascript:;" rel="nofollow"><img src="'.$server.'" style="height: 12px;" alt="server"></a>'; //'.$lazysrc.'
                    if (get_option('site_deepal_blue_switcher')) echo '<a href="javascript:;" target="" rel="nofollow"><img class="magnetics" data-magnet-scale="1" data-magnet-step="" src="'.$img_cdn.'/images/svg/deepal-blue.svg" alt="deepal-blue" style="height: 14px;filter:invert(0.5);"></a>';
                    if (get_option('site_space_x_switcher')) echo '<a href="//spacex.com" target="_blank" rel="nofollow"><img class="magnetics" data-magnet-scale="1" data-magnet-step="" src="'.$img_cdn.'/images/svg/SpaceX.svg" alt="SpaceX" style="height: 10px;filter:invert(0.5);margin-left:5px;"></a>';
                    // if(get_option('site_not_ai_switcher')) echo '<a href="//notbyai.fyi" target="_blank" rel="nofollow"><img src="'.$img_cdn.'/images/svg/not-by-ai.svg" alt="notbyai" style="height: 15px;filter:invert(0.5);"></a>';
                    if(get_option('site_construction_switcher')) echo '<style>.alarm_lamp span#spot::before,.alarm_lamp span#spot::after{content:none;}.alarm_lamp span#spot,.alarm_lamp span#bar::before,.alarm_lamp span#bar::after{content:"";width:33%;height:78%;background:red;box-shadow:rgb(255 0 0 / 80%) 0 0 20px 0px;position:absolute;top:50%;left:50%;transform:translate(0%,-50%);-webkit-transform:translate(0%,-50%);animation-duration:3s;animation-delay:0s;animation-timing-function:step-end;animation-iteration-count:infinite;animation-direction:normal;}.alarm_lamp span#bar::before{left:0%;animation-name:alarmLamp_bar_before;-webkit-animation-name:alarmLamp_bar_before;}.alarm_lamp span#bar::after{left:auto;right:0%;background:blue;box-shadow:rgb(0 0 255 / 80%) 0 0 20px 0px;animation-name:alarmLamp_bar_after;-webkit-animation-name:alarmLamp_bar_after;}.alarm_lamp{display:inline-block;padding:0 2px!important;box-sizing:border-box;position:relative;vertical-align:middle;border:1px solid transparent;}.alarm_lamp span{height:100%;display:block;position:inherit;}.alarm_lamp span#bar{width:100%;}.alarm_lamp span#spot{max-width:32%;background:white;transform:translate(-50%,-50%);-webkit-transform:translate(-50%,-50%);box-shadow:rgb(255 255 255 / 100%) 0 0 20px 0px;animation-name:alarmLamp_spotlight;-webkit-animation-name:alarmLamp_spotlight;}</style><a href="javascript:void(0);" class="alarm_lamp" style="width:58px;height:12px;width: 20%;height: 5%;position: fixed;z-index: 999;top: 90%;left: 50%;transform: translate(-50%, -50%);opacity: .1;" title="站点正处施工中.."><span id="bar"></span><span id="spot"></span></a>';
                ?>
            </p>
          </ul>
          <ul style="text-align:right">
              <!--<li id="feed"><a href="<?php bloginfo('rss2_url'); ?>" target="_blank" style="/*font-weight:bold;*/">RSS</a></li>-->
              <?php
                  $bottom_nav_array = explode(',',get_option('site_bottom_nav'));
                  $bottom_nav_array_count = count($bottom_nav_array);
                  for($i=0;$i<$bottom_nav_array_count;$i++){
                      $cat_slug = trim($bottom_nav_array[$i]);
                      $cat_term = get_category_by_slug($cat_slug);
                      if($cat_slug&&$cat_term){
                          echo '<li id="'.$cat_slug.'"><a href="'.get_category_link($cat_term->term_id).'" target="_blank">'.$cat_term->name.'</a></li>';
                      }
                  };
                  if(get_option('site_map_switcher')) echo '<li id="sitemap"><a href="' . get_bloginfo('url') . '/sitemap.xml" target="_blank">站点地图</a></li>';
              ?>
              <p style="margin:auto;opacity:.75;font-size:12px;font-style:italic"> WordPress Theme <a href="//github.com/2Broear/2BLOG" style="color:inherit;" target="_blank"><b title="v<?php echo get_theme_info(); ?>">2BLOG</b>™</a>  Made With ❤️ @2022 </p>
          </ul>
        </span>
      </div>
    </div>
    <div class="functions-tool">
        <div class="inside-functions">
            <div class="box magnetics">
                <?php
                    $fixed_theme = get_option('site_darkmode_fixed');
                    $theme_class = '';
                    $theme_title = '主题切换';
                    $theme_titles = '点击根据时段自动设置主题';
                    $theme_event = 'darkmode()';
                    $theme_events = 'automode(true)';
                    if ($fixed_theme) {
                        $static_text = '🚫已禁用（当前 ' . $fixed_theme . ' 常驻）';
                        $theme_title = $theme_title . $static_text;
                        $theme_titles = $theme_titles . $static_text;
                        $theme_class = ' disableds';
                        // $theme_event = $theme_events = ''; // switch automode without cookies 
                        $theme_event = $theme_events;
                        $theme_events = '';
                    }
                ?>
                <div class="dark<?php echo $theme_class; ?> magnetic" title="<?php echo $theme_title; ?>" onclick="<?php echo $theme_event; ?>" data-magnet-scale="1.05" data-magnet-step="0.5">
                    <i class="icom icon-moon"></i>
                    <!--<svg id="scale"><circle cx="20" cy="20" r="20" /></svg>-->
                </div>
                <div class="top magnetic" title="返回顶部" data-magnet-scale="1.05" data-magnet-step="0.5"><em>顶</em></div>
                <div class="bottom magnetic" title="跳至评论" data-magnet-scale="1.05" data-magnet-step="0.5"><em>评</em></div>
                <div class="pagePer<?php echo $theme_class; ?> magnetic glow" title="<?php echo $theme_titles; ?>" onclick="<?php echo $theme_events; ?>" data-magnet-scale="1.1" data-magnet-step="0.25" style="transform: translate(-50%,-50%);">
                    <strong data-percent="0"></strong>
                    <i style>
                        <span class="wave"></span>
                    </i>
                </div>
            </div>
        </div>
    </div>
</div>
<svg style="display: none;">
    <defs>
        <filter id="x" height="500%">
            <feTurbulence baseFrequency="0.01 0.02" numOctaves="2" result="t0"></feTurbulence>
            <feDisplacementMap in="SourceGraphic" in2="t0" result="d0" scale="5"></feDisplacementMap>
            <feComposite in="SourceGraphic" in2="d0" operator="atop" result="0"></feComposite>
            <feTurbulence baseFrequency="1" numOctaves="2" result="t1"></feTurbulence>
            <feDisplacementMap in="0" in2="t1" result="d1" scale="2"></feDisplacementMap>
            <feComposite in="0" in2="d1" operator="atop" result="1"></feComposite>
            <feOffset dx="-3" dy="-3" in="1"></feOffset>
        </filter>
    </defs>
</svg>
<!--<div style="position: absolute;inset: 0px;z-index: -1;backdrop-filter: url(#b2rac0c6h);"></div>-->