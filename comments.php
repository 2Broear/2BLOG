<?php
    global $post, $lazysrc, $src_cdn, $img_cdn;
    $post_ID = $post->ID;
    $third_cmt = get_option('site_third_comments');
    $comment_sw = $third_cmt=='Valine' ? true : false;//get_option('site_valine_switcher');
    $twikoo_sw = $third_cmt=='Twikoo' ? true : false;//get_option('site_twikoo_switcher');
    $wp_ajax_comment = get_option('site_ajax_comment_switcher');
    $wp_ajax_comment_paginate = get_option('site_ajax_comment_paginate');
    $ai_powered = get_option('site_chatgpt_switcher');
    $ai_comment = $ai_powered && get_option('site_chatgpt_ai_comments');
    $words_typer = $ai_powered && get_option('site_chatgpt_type_sw');
    $shuffle_typer = false; //get_option('site_chatgpt_type_shuffle', 'false');
    if (is_single()) {
        adsense_shortcode('adsense_list_context');
?>
    <div class="share" style="<?php //if(!$comment_sw) echo 'margin-top:15px'; ?>">
        <a id="dislike" class="magnetics<?php $pid=get_the_ID();$liked = has_user_liked_post($pid, get_user_identifier($pid));if ($liked) echo ' liked';?>" title="<?php echo $liked ? '没啥东西（Dislike）' : '有点东西（Like）' ?>" href="javascript:;" data-action="like" data-id="<?php echo $pid; ?>" data-nonce="<?php echo wp_create_nonce('post_like_' . $pid); ?>" class="" <?php if(!$comment_sw) echo 'onclick="postLike(this)"'; ?>>
            <?php if (!$liked) echo '<div class="user"><small>看官留步~~本文海星💕么？要不要点个赞👍✨~</small><div id="list"></div></div>'; ?>
            <span id="like" class="count magnetic">
                <i id="counter"><?php $like=get_post_meta($post_ID,'post_liked',true);echo $like ? $like : '0'; ?></i>
                <em style="background:url(<?php echo $img_cdn; ?>/images/shareico.png) no-repeat -404px 4px"></em>
            </span>
        </a>
        <a id="qq" class="magnetic glow disableds" title="分享QQ" href="https://connect.qq.com/widget/shareqq/index.html?<?php echo $para_str = 'url='.get_permalink().'&p='.custom_excerpt(50, true).'&title='.get_the_title().'&summary='.custom_excerpt(100, true).'&pics='.get_postimg(); ?>" target="_blank"><span><em style="background:url(<?php echo $img_cdn; ?>/images/shareico.png) no-repeat -9px 4px"></em></span></a>
        <a id="qzone" class="magnetic glow" title="分享空间（QZone）" href="https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?<?php echo $para_str; ?>" target="_blank"><span><em style="background:url(<?php echo $img_cdn; ?>/images/shareico.png) no-repeat -88px 4px"></em></span></a>
        <a id="Poster" class="magnetic glow" title="图文海报（Poster）"><span id="recall" onclick="getPoster(this)"><em style="background:url(<?php echo $img_cdn; ?>/images/shareico.png) no-repeat -245px 4px"></em></span></a>
        <!--<img decoding="async" loading="lazy" data-src="<?php echo $bilibili_wink = $img_cdn . '/images/bilibili_wink.webp'; ?>" alt="bilibili_wink" style="margin: -15px auto auto;opacity:.75;">-->
    </div>
<?php
    }
    $user_name = array_key_exists("comment_author_".COOKIEHASH, $_COOKIE) ? $_COOKIE["comment_author_" . COOKIEHASH] : false;
    $user_mail = array_key_exists("comment_author_email_".COOKIEHASH, $_COOKIE) ? $_COOKIE["comment_author_email_" . COOKIEHASH] : false;
    $user_link = array_key_exists("comment_author_url_".COOKIEHASH, $_COOKIE) ? $_COOKIE["comment_author_url_" . COOKIEHASH] : false;
    $user_logged = is_user_logged_in();
    if ($user_logged) {
        $wp_user = wp_get_current_user(); //get_currentuserinfo();// global $current_user;// print_r($wp_user);
        $user_name = $wp_user->user_nicename; // $_COOKIE["comment_author_" . COOKIEHASH];
        $user_mail = $wp_user->user_email; // $_COOKIE["comment_author_email_" . COOKIEHASH];
        $user_link = $wp_user->user_url; // $_COOKIE["comment_author_url_" . COOKIEHASH];
    }
    $add_tips = get_option('site_comment_autofill') && !$user_logged ? '（输入邮箱即时更新头像，老用户可自动填充信息）' : '（您的评论信息会自动保存到浏览器）';
    $welcome = '欢迎您，'.$user_name.'！您可以在这里畅言您的的观点与见解！'; //.$wp_login;
    if ($comment_sw) {
        $welcome = "既来之则留之~ 欢迎在下方留言评论，提交评论后还可以撤销或重新编辑。"; //
    } elseif ($twikoo_sw) {
        $welcome = "既来之则留之~ 欢迎在下方留言评论";
    }
    $comment_allowed = comments_open() || is_category()&&$post->comment_status=="open";
    $comments_number = get_comments_number();
    if ($comments_number >= 0 && $comment_allowed) {
?>
    <div class="main">
        <span id="respond">
            <h2> 评论留言 </h2>
        </span>
        <p class="comment-form-cookies-consent"><?php echo $welcome . $add_tips; ?></p>
    </div>
<?php
    }
    if (is_single()) {
?>
        <style>
            body{position: relative;}
            :root{/*--preset-fa:#fafafa;--preset-e:#eee;--preset-d:#ddd;--preset-c:#ccc;--preset-9:#949494;--preset-8:#888;--preset-6:#666;--preset-4a:#4a4a4a;--preset-3a:#3a3a3a;--preset-2b:#2b2b2b;--radius:10px*/--padding-num:15px;}
            .captureBox{width:100%;height:100%;}#capture{max-width:300px;min-width:280px;color:var(--preset-2b);text-align:center;border-radius:var(--radius);background:var(--preset-fa);overflow:hidden;font-family:var(--font-ms);position:fixed;top:0;left:0;z-index:-99999;/*transform:scale(2);-webkit-transform:scale(2);*/}#capture header{width:auto;height:auto;margin:0 auto;padding:20px var(--padding-num) 0;background:var(--preset-e);border-top-left-radius:var(--radius);border-top-right-radius:var(--radius)}#capture header img{max-width:100%;min-height:168px;max-height:188px;width:100%;object-fit:cover;border-radius:inherit;background:currentColor;margin:0 auto;display:inherit}#capture aside{text-align:left;padding:25px var(--padding-num) var(--padding-num);box-sizing:border-box;position:relative}#capture aside h3{margin:0;max-width:58%;text-overflow:ellipsis;overflow:hidden;/*max-height:50px*/}#capture aside p{color:var(--preset-6);font-size:0.8rem;font-weight:300;line-height:23px;min-height:36px}#capture aside small{color:var(--preset-c);width:100%;display:inherit;text-align:right;font-size:12px;padding-top:10px}#capture aside small span{margin:auto 5px}#capture aside small span a{color:inherit;}#capture aside #qrcode{width:100px;height:100px;background:var(--preset-fa);padding:10px;box-sizing:inherit;position:absolute;top:-50px;right:30px;box-shadow:rgb(0 0 0 / 0.18) 0px 5px 20px 0px}#capture aside #qrcode img{width:100%;height:100%}#capture footer{color:var(--preset-c);font-size:12px;padding:15px 0;border-top:1px solid var(--preset-e)}#html2img::before{width:200%;height:2px}#html2img::after{width:2px;height:150%}#html2img{/*padding:var(--padding-num);border:2px solid red;*/box-sizing:border-box;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);-webkit-transform:translate(-50%,-50%);z-index:99999}#mask,#html2img::before,#html2img::after{content:'';/*background:red;*/position:absolute;top:inherit;left:inherit;transform:inherit;-webkit-transform:inherit;z-index:-1}.poster{display:none}.poster.active{display:block}.poster.active #mask{width:100%;height:100%;background: rgb(0 0 0 / 36%);top:0;left:0;z-index: 9999;/*backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px);*/}#html2canvas{max-width:100%;max-height:100%;/*transform:translate(0,-0.5px)*/}#html2canvas img#loading{height:auto;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);-webkit-transform:translate(-50%,-50%)}#html2canvas img{max-width:100%;border-radius:inherit;display:inherit}#html2canvas #loadbox{min-width:280px;max-width:300px;min-height:388px;max-height:412px;background:var(--preset-fa);box-shadow:rgb(0 0 0 / 0.18) 0px 5px 20px 0px;border-radius: var(--radius);position:relative}#loadbox h3{color:var(--preset-fa);font-size: 1rem;line-height:66px;margin:0 auto;width:100%;background:var(--preset-3a);background:linear-gradient(to right, var(--preset-2b), var(--preset-3a));border-top-left-radius:var(--radius);border-top-right-radius:var(--radius);position:absolute;top:0}#loadbox img#loading{top:58%}#loadbox #cancel:hover{transform:rotate(-90deg);-webkit-transform:rotate(90deg);background:var(--theme-color)}#loadbox #cancel{position: absolute;top: -22px;right: -22px;z-index: 1;background: var(--preset-3a);border: 4px solid var(--preset-e);border-radius: 50%;padding: 20px;cursor:pointer;transition:transform .35s ease}span#cancel:before{transform:translate(-50%,-50%) rotate(45deg)}span#cancel::after{transform:translate(-50%,-50%) rotate(-45deg)}span#cancel:before,span#cancel:after{content:"";width:52%;height:4px;background:var(--preset-fa);position:inherit;top:50%;left:50%}#loadbox #poster{border-radius:inherit;display:block;position:inherit}
            #capture header em{display: block;width: 100%;min-height:168px;max-height:188px;border-radius:inherit;}
            .share:hover::after {
                opacity: .55;
            }
            .share {
                position: relative;
                margin-bottom: 35px;
            }
            .share a {
                z-index: 1;
            }
            .share::after {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url(<?php echo $bilibili_wink; ?>) center center /contain no-repeat;
                z-index: 0;
                opacity: .15;
                mask: radial-gradient(transparent 15%, black 85%);
                mask: -webkit-radial-gradient(transparent 15%, black 85%);
                transition: opacity .75s ease;
            }
        </style>
        <script type="text/javascript">
            function poster_sw() {
                const poster = document.querySelector(".poster");
                poster.classList && poster.classList.contains('active') ? poster.classList.remove('active') : poster.classList.add('active');
            }
            
            function getPoster(t) {
                // 防重复点击
                if (document.querySelector("#capture")) {
                    poster_sw();
                    return;
                }
                t.parentNode.classList.add("disabled");
                // 生成 #capture 的 DOM（样式由全局 CSS 控制）
                const captureHTML = `
                    <div id="capture">
                        <header>
                            <em style="background: url('${<?php echo json_encode(get_postimg(0,$pid,true)); ?>}') center center / cover"></em>
                        </header>
                        <aside>
                            <h3>${<?php echo json_encode(get_the_title()); ?>}</h3>
                            <p>${<?php echo json_encode(custom_excerpt(66, true)); ?>}</p>
                            <small>
                                <span contenteditable="true">
                                    ${<?php echo json_encode(get_the_tag_list('',' ','', $pid)); ?> || '<b>' + <?php echo json_encode(get_option('site_nick')); ?> + '</b>&nbsp;'}
                                </span>
                                ${<?php echo json_encode(get_the_time('d-m-Y')); ?>}
                            </small>
                            <span id="qrcode"></span>
                        </aside>
                        <footer>
                            ${<?php echo json_encode(get_the_tag_list('',' ','', $pid)); ?> 
                                ? '<b>SHARING VIA ' + <?php echo json_encode(get_option('site_nick')); ?> + '</b>' 
                                : '<i>Poster shared in ' + new Date().toLocaleString() + '</i>'}
                        </footer>
                    </div>
                    <div class="poster active">
                        <div id="html2img">
                            <div id="html2canvas">
                                <div id="loadbox">
                                    <img id="loading" src="<?php custom_cdn_src('img'); ?>/images/loading_3_color_tp.png" />
                                    <h3>正在生成海报，请等待..</h3>
                                    <span id="cancel" onclick="poster_sw()"></span>
                                    <span id="poster"></span>
                                </div>
                            </div>
                        </div>
                        <div id="mask"></div>
                    </div>`;
            
                const div = document.createElement('div');
                div.innerHTML = captureHTML;
                document.body.appendChild(div);
            
                // 加载 qrcode 并生成
                asyncLoad("<?php echo $src_cdn; ?>/js/qrcode/qrcode.min.js", function(){
                    new QRCode(document.getElementById("qrcode"), {
                        text: location.href,
                        width: 100,
                        height: 100,
                        colorDark: "#000000",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.L
                    });
                    // 生成 canvas
                    asyncLoad('<?php echo $src_cdn; ?>/js/html2canvas/html2canvas.min.js', function(){
                        html2canvas(document.querySelector('#capture'), {
                            useCORS: true,
                            allowTaint: true,
                            scrollX: 0,
                            scrollY: 0,
                            backgroundColor: null
                        }).then(canvas => {
                            canvas.toBlob(function(blob){
                                const newImg = document.createElement("img");
                                newImg.src = URL.createObjectURL(blob);
                                document.getElementById('poster').appendChild(newImg);
                            }, "image/png", 1);
                            t.parentNode.classList.remove("disabled");
                            console.log('html2canvas done.');
                        });
                    });
                });
            }
            
            function postLike(button) {
                const isLiked = button.classList.contains('liked');
                const action = isLiked ? 'unlike' : 'like';
                const postId = button.dataset.id;
                const nonce = button.dataset.nonce;
            
                // 发送前禁用按钮防连点
                button.disabled = true;
            
                const formData = new FormData();
                formData.append('action', 'post_like');
                formData.append('post_id', postId);
                formData.append('like_action', action);
                formData.append('_ajax_nonce', nonce);
            
                fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                    method: 'POST',
                    body: formData,
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // 更新计数
                        const tips = button.querySelector('.user');
                        const counter = document.querySelector('#counter');
                        if (counter) counter.innerText = data.data.count;
            
                        // 切换按钮样式
                        if (data.data.action === 'liked') {
                            button.classList.add('liked');
                            button.title = '没啥东西（Dislike）';
                            if (tips) tips.remove();
                        } else {
                            button.classList.remove('liked');
                            button.title = '有点东西（Like）';
                        }
                    } else {
                        alert(data.data || '操作失败');
                    }
                })
                .catch(error => {
                    alert('网络错误，请重试');
                })
                .finally(() => {
                    button.disabled = false;
                });
            }
        </script>
<?php 
    }
    if ($comment_sw) {
        echo '<div id="vcomments" class="v"></div>';
    } elseif ($twikoo_sw) {
        echo '<div id="tcomment"></div>';
    } else {
        $avatar_src = match_mail_avatar($user_mail);
        parse_str($_SERVER['QUERY_STRING'], $parameters);
        // $commenter = wp_get_current_commenter();
        $text_submit = '提交评论';
        $text_loadmore = '加载更多评论';
        $admin_email = get_bloginfo('admin_email');
        $cf_turnstile_wordpress = get_cf_turnstile('Wordpress');
?>
    <div id="vcomments" class="v">
        <link type="text/css" rel="stylesheet" href="<?php echo $src_cdn; ?>/style/valine.css?v=<?php echo get_theme_info(); ?>" />
        <?php 
            if ($comment_allowed) {
                if ($cf_turnstile_wordpress) {
                    echo '<div id="widget-container"></div>';
                    the_cf_turnstile();
                }
        ?>
            <div class="vwrap magnetics" data-magnet-scale="1" data-magnet-step="0">
                <form action="<?php echo esc_url(home_url('/')); ?>wp-comments-post.php" method="post" style="height: auto;border-radius: inherit;">
                    <div class="vheader item3">
                        <div class="avatar">
                            <span id="avatar">
                            <img class="user" alt="avatar" <?php echo $lazysrc.'="'.$avatar_src.'"';unset($lazysrc); ?> />
                            </span>
                        </div>
                        <input class="vnick vinput" type="text" id="author" name="author" placeholder="昵称" autocapitalize="off" autocomplete="off" autocorrect="off" value="<?php echo $user_name; ?>" />
                        <input class="vmail vinput" type="email" id="email" name="email" placeholder="邮箱" autocapitalize="off" autocomplete="off" autocorrect="off" value="<?php echo $user_mail; ?>" />
                        <input class="vurl vinput" type="url" id="url" name="url" placeholder="网址" autocapitalize="off" autocomplete="off" autocorrect="off" value="<?php echo $user_link; ?>" />
                    </div>
                    <div class="vedit txt-right">
                        <textarea name="comment" id="veditor" class="veditor vinput" placeholder="<?php $placeholder = $ai_comment ? '快来“@2BER”领取你的专属回复！' : '快来玩右下角的“涂鸦画板”！';$replytocom = array_key_exists('replytocom',$parameters) ? $parameters['replytocom'] : false;echo $replytocom ? '正在回复给：@'.get_comment_author($replytocom) : $placeholder; ?>"></textarea>
                        <?php
                            // if ($cf_turnstile_wordpress && !$wp_ajax_comment) echo '<input type="hidden" name="cf-turnstile-response" id="cf-turnstile-response" value="0">';  // send turnstile token
                            echo get_comment_id_fields($post_ID);
                            do_action('comment_form', $post_ID);
                            // comment_form();
                        ?>
                        <div class="canvas_paint_board" style="display: none; font-size: 12px;">
                            <div class="paint_tools">
                                <input type="color" id="fill" class="canvas_tool" title="画笔颜色" style="background: whitesmoke;">&nbsp;&nbsp;粗细&nbsp;&nbsp;
                                <input type="number" id="bold" class="canvas_tool" title="画笔粗细" style="width: 50px; border: 1px solid whitesmoke;">&nbsp;&nbsp;
                                <button type="button" id="undraw" class="canvas_tool" title="上一步"> 撤销 </button>&nbsp;&nbsp;
                                <button type="button" id="redraw" class="canvas_tool" title="下一步"> 重做 </button>&nbsp;&nbsp;
                                <button type="button" id="eraser" class="canvas_tool" title="橡皮擦"> 擦除 </button>&nbsp;&nbsp;
                                <button type="button" id="clear" class="canvas_tool" title="全部清除"> 清屏 </button>&nbsp;
                            </div>
                            <canvas id="canvas" style="cursor: crosshair; margin: 15px auto; display: block; border-radius: 10px;">Your browser does not support the canvas element.</canvas>
                        </div>
                        <div class="vctrl">
                            <?php 
                                $reply_states = $replytocom ? 'inline-block' : 'none';
                                $reply_context = $wp_ajax_comment ? '取消回复' : get_cancel_comment_reply_link('取消回复');
                                echo '<span class="vsubmits vbtns" rel="nofollow" id="cancel-comment-reply-link" class="cancel-comment-reply-link" href="javascript:void(0);" style="display:' . $reply_states .';"> ' . $reply_context . '</span>';
                            ?>
                            <span class="painting-btn" title="CANVAS 你画我猜~">「 涂鸦画板 」</span>
                            <!--<span class="vemoji-btn">关闭表情</span>-->
                            <!--<span class="vpreview-btn"></span>-->
                            <?php
                                $emojis_obj = new stdClass();
                                $emojis_obj->bilibili = array('bilibili','bilibili 表情包');
                                $emojis_obj->heo = array('heo','Heo 表情包');
                                $emojis_obj->bren = array('bren','FB 表情包');
                                $emojis_default = $emojis_obj->bilibili; //heo
                                // $emojis_switch = $emojis_obj->heo; //bilibili
                                // print_r($emojis_obj);
                                echo '<span class="ESwitch-btn" title="请选择你的表情！" style="display:inherit;position: relative;"><u>'.$emojis_default[1].'</u><ol class="emoji_list magnetic glow" data-magnet-scale="1">';
                                    foreach ($emojis_obj as $emoji) {
                                        echo '<li class="emoji_sw" data-emoji="'.$emoji[0].'">' . $emoji[1] . '</li>';
                                    }
                                echo '</ol></span>';
                            ?>
                            <span class="vprivate-btn" title="悄悄地说话，打枪的不要（勾选后评论仅你和博主可见）">
                                <label for="is_private_comment">
                                    <input type="checkbox" name="is_private_comment" id="is_private_comment" value="1" /><b>悄悄话~</b>
                                </label>
                            </span>
                        </div>
                        <div class="vcontrol">
                            <div class="col col-80 text-right">
                                <button type="button" id="repushBtn" class="vsubmit vbtn" style="display:none"> 重新提交 </button>
                                <button id="pushBtn" type="submit" class="submit_btn vsubmit vbtn magnetic glow" value="<?php echo $text_submit; ?>" data-pid="<?php echo $post_ID; ?>" data-cid="0" data-nonce="<?php echo wp_create_nonce( 'comment_dynamic_' ); //wp_create_nonce( 'comment_form' ); ?>" />回复</button>
                                <?php //cancel_comment_reply_link('取消回复'); ?>
                            </div>
                        </div>
                        <div class="info">
                            <div class="timeRecord" style="display:none;">编辑保存于：<b></b></div>
                            <!--<div class="power txt-right" style="display:none;">Powered By <a href="https://valine.js.org" target="_blank">Valine</a> v1.3.10</div>-->
                        </div>
                        <div class="vemojis">
                            <?php
                                global $lazysrc;
                                $emojis_counts = 64;
                                $default_src = custom_cdn_src('img', true) . '/images/emojis';
                                $bren_files = array(
                                    0  => 'bren_smug.webp',
                                    1  => 'bren_smirk.webp',
                                    2  => 'bren_melon.webp',
                                    3  => 'bren_lieflat.webp',
                                    4  => 'bren_speechless.webp',
                                    5  => 'bren_peek.webp',
                                    6  => 'bren_hello.webp',
                                    7  => 'bren_ok.webp',
                                    8  => 'bren_received.webp',
                                    9  => 'bren_like.webp',
                                    10 => 'bren_heart.webp',
                                    11 => 'bren_cc.webp',
                                    12 => 'bren_friendlink.webp',
                                    13 => 'bren_rss.webp',
                                    14 => 'bren_updated.webp',
                                    15 => 'bren_wip.webp',
                                    16 => 'bren_newtheme.webp',
                                    17 => 'bren_403.webp',
                                    18 => 'bren_wormhole.webp',
                                    19 => 'bren_renew.webp',
                                );
                                foreach ($emojis_obj as $emoji) {
                                    $emoji_name = $emoji[0];
                                    $is_bilibili = $emoji_name === $emojis_obj->bilibili[0];
                                    $is_bren = $emoji_name === $emojis_obj->bren[0];
                                    $emojis_counts = $is_bren ? 20 : 64;
                                    $emojis_src = $is_bren ? 'https://www.foreverblog.cn/stickers/bren/v1/' : $default_src;
                                    $dir_fix = $is_bilibili ? $emojis_obj->bilibili[0] . '/b' : $emoji_name . '/';
                                    $display_cls = $emoji_name === $emojis_default[0] ? 'block' : 'none';
                                    echo '<div class="emojis '.$emoji_name.'" style="display: '.$display_cls.';">';
                                    for ($i=0; $i<$emojis_counts; $i++) {
                                        if ($is_bilibili) $i = $i < 10 ? '0'.$i : $i;
                                        $file_name = $is_bren ? $bren_files[$i] : $dir_fix . $i . '.png';
                                        echo '<img class="vemoji" ' . $lazysrc . '="' . $emojis_src . '/'. $file_name . '" alt="h' . $i . '" data-map=":' . $emoji_name . '#' . $i . ':" />'; // crossorigin="Anonymous"
                                    }
                                    echo '</div>';
                                }
                            ?>
                        </div>
                        <div class="vinput vpreview txt-center" style="display:none"></div>
                    </div>
                    <div style="display:none;" class="vmark"></div>
                </form>
            </div>
        <?php
            }
            $per_page = get_option('comments_per_page', 15);
            $comment_order = get_option('comment_order'); //get_option('site_ajax_comment_paginate') ? 'DESC' : get_option('comment_order');
            // Basic Common Comments(comment_parent==0)
            $comments = get_comments(array(
                'post_id' => $post_ID,
                'order'   => $comment_order,
                'orderby' => 'comment_date_gmt',
                'number'  => $per_page,
                // 'status'  => 'approve', // approved only
                // 'default_comments_page' => 'newest', //get_option('default_comments_page')
                // 'hierarchical' => true,
                'offset'  => 0,
                'parent'  => 0  // top comments only
            ));
            // $comments_all = get_descendant_comment_count($comment_ID);
            $comments_all = get_comments(array(
                'post_id' => $post_ID,
                // 'status'  => 'approve', // approved only
                'count'  => true,
                'parent'  => 0  // top comments only
            ));
            $comment_count = count($comments);
            if ($comment_allowed) {
                // if ($comments_number > 0)
                echo '<div class="wp_comment_count"><strong id="count">'.$comments_number.'</strong> 条评论</div>';
            } else {
                echo '<p class="disabled_comment" style="font-family:serif">===== 由于某些原因已关闭页面评论 =====</p>';
            }
        ?>
        <div class="vlist" id="comments" <?php if (!$comment_allowed) echo 'style="opacity:.75;"'; ?>>
        <?php
            if ($comment_count == 0) {
                if ($comment_allowed) echo '<p class="no_comment" style="text-align: center;padding: 15px 0;">👋 还没人评论，来抢沙发吗？</p>';
            } else {
                if ($wp_ajax_comment && $wp_ajax_comment_paginate) {
                    // print_r($comments);
                    foreach ($comments as $each) {
                        if($each->comment_parent != 0){
                            return;
                        }
                        wp_comments_template($each);
                        // 遍历子评论列表 https://wp-kama.com/function/WP_Comment::get_children
                        $child_comment = $each->get_children(array(
                            'hierarchical' => 'threaded',
                            'order'        => 'ASC', // fixed ASC on ajax_paginate $comment_order
                            'orderby' => 'comment_date_gmt',
                            // 'status'       => 'approve',
                            // 'default_comments_page' => 'newest', //get_option('default_comments_page')
                        ));
                        $child_count = count($child_comment);
                        if ($child_count >= 1) {
                            $child_counts = get_descendant_comment_count($each->comment_ID);
                            $max_overview = 3;
                            $child_overview = $child_counts > $max_overview; // all included children count
                            $overview_mask = $child_overview ? ' overview' : '';
                            $overview_button = $child_overview ? ' <button class="vbtn extend_addon magnetic glow" style="">展开 '. $child_counts - $max_overview .' 条评论</button>' : '';
                            echo '<ul class="children'. $overview_mask .'" data-cpid="'.$each->comment_ID.'">'; //'<div class="vquote">'; //
                                wp_child_comments_loop($each);
                            echo $overview_button . '</ul>'; //'</div>'; //
                        }
                    }
                } else {
                    function custom_comment($comment, $args, $depth) {
                        global $lazysrc; //, $admin_email
                        $admin_email = get_bloginfo('admin_email');
                        $GLOBALS['comment'] = $comment; 
                        $approved = $comment->comment_approved == "1";
                        // $tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
                        // $id = get_comment_ID();
                        $comment_author = $comment->comment_author;
                        $comment_ID = $comment->comment_ID;
                        $is_ai_comment = get_comment_meta( $comment_ID, '_2ber_ai_reply', true ) || get_comment_meta( $comment_ID, '_2ber_ai_processing', true );
                        $is_thoughtful_comment = get_comment_meta( $comment_ID, '_thoughtful_comment', true );
                        $is_private_comment = get_comment_meta( $comment_ID, 'is_private_comment', true );
                        $is_ai_spam = get_comment_meta( $comment_ID, '_ai_spam_reason', true );
                        // apply ai reply status
                        ajax_ai_reply_status($comment);
                        $is_ai_pending = $comment->two_ber_ai_pending;
                        if ( !$approved ) {
                            // 如果评论未审核且当前访客无权查看，则不输出任何内容
                            if (!can_view_unapproved_comment( $comment )) {
                                return;
                            }
                            $comment->comment_content = '<small style="opacity:.5;display:block;"> [ 等待评论审核，通过正常显示。] </small>' . $comment->comment_content;
                        }
                        $comment_user_info = the_comment_full_info($comment->comment_author_email, $comment->comment_author_url);
                        $url_outdated = $comment_user_info['url_outdated'];
                    ?>
                        <div class="vcard magnetic glow<?php if ($is_ai_comment && !$is_ai_pending) echo ' ai';if ($is_ai_spam) echo ' spam';if ($is_thoughtful_comment) echo ' thoughtful';if ($is_private_comment) echo ' private'; ?>" data-magnet-scale="1" data-magnet-step="0" id="comment-<?php echo $comment_ID; ?>" data-ai-pending="<?php echo $is_ai_pending ?>">
                            <a class="noslide avatar" rel="nofollow crossorigin" href="<?php echo $comment_author_url = get_comment_author_url(); //normalize_comment_url(get_comment_author_url(), true); ?>" target="_blank" title="<?php echo $comment_user_info['tip_outdated']; ?>" data-outdated="<?php echo $url_outdated; ?>">
                                <?php 
                                    if (get_option('show_avatars')) {
                                        $email = get_comment_author_email();
                                        echo '<img class="vimg" '.$lazysrc.'="'.match_mail_avatar($email).'" width=50 height=50 alt="user_avatar" />';
                                        // unset($lazysrc);
                                    }
                                ?>
                            </a>
                            <div class="vh" rootid="comment-<?php echo $comment_ID; ?>">
                                <div class="vhead">
                                    <a class="vnick" rel="nofollow crossorigin" href="<?php echo $comment_author_url; ?>" target="_blank" data-outdated="<?php echo $url_outdated; ?>">
                                        <em><?php comment_author(); ?></em>
                                    </a>
                                    <?php
                                        if ($is_ai_comment && !$is_ai_pending) {
                                            echo '<span class="vsys vai">AI Comment #' . $comment_ID . '</span>';
                                        } else {
                                            $is_admin = $email == $admin_email;
                                            if ($is_admin) {
                                                echo '<span class="vsys vadmin">Admin</span>';
                                            } else {
                                                // if ($comment_user_info['is_friend_link']) echo '<span class="vsys vfriend">🤝</span>';
                                                echo '<span class="vsys vlevel" title="综合评级（互动数量/年限）" data-score="'.$comment_user_info['lv_score'].'">' . $comment_user_info['lv_output'] . '</span>';
                                            }
                                            $userAgent = get_userAgent_info($comment->comment_agent);
                                            echo $approved ? '<span class="vsys vagent">'.$userAgent['browser'].' / '.$userAgent['system'].' '. $userAgent['system_version'] .'</span>' : '<span class="vsys auditing">待审核</span>';
                                            if ($is_thoughtful_comment) echo '<span class="vsys vthoughtful" title="AI Powered @2BER">✨亮评 #' . $comment_ID . '</span>';
                                            if ($is_private_comment) echo '<span class="vsys vprivate">Private</span>';
                                        }
                                    ?>
                                </div>
                                <div class="vmeta">
                                    <span class="vtime"><?php echo get_comment_time('Y-m-d'); ?></span>
                                    <?php 
                                        if ($is_ai_spam) echo '<span class="vedited vspam" title="@2BER：'.$is_ai_spam.'">Spam</span>';
                                        if ($approved) {
                                            if (get_option('site_ajax_comment_switcher')) {
                                                global $post;
                                                $tips = '回复ta的评论';
                                                $nonce = '';
                                                if ($is_ai_comment) {
                                                    $tips = '追问AI无需@';
                                                    // $nonce = wp_create_nonce( 'wp_rest' );
                                                }
                                                echo '<a rel="nofollow" class="vat noslide comment-reply-link" href="javascript:void(0);" data-commentid="'.$comment_ID.'" data-postid="'.$post->ID.'" data-belowelement="comment-'.$comment_ID.'" data-respondelement="respond" data-nonce="'.$nonce.'" data-replyto="'.$comment_author.'" title="'.$tips.'" aria-label="正在回复给：@'.$comment_author.'">回复</a>'; //if ($comment_allowed) 
                                            } else {
                                                echo comment_reply_link(array_merge($args, array(
                                                    'reply_text' => '回复',
                                                    'depth' => $depth, 
                                                    'max_depth' => $args['max_depth']
                                                )));
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="vcontent">
                                    <?php
                                        $content = $comment->comment_content; //strip_tags($comment->comment_content);
                                        $parent = $comment->comment_parent;
                                        // if (!$approved) $content = '<small style="opacity:.5">[ 等待评论审核，通过正常显示。 ]</small>';
                                        // if ($parent > 0) $content = '<a href="#comment-'.$parent.'">@'. get_comment_author($parent) . '</a> , ' . $content;
                                        echo apply_filters( 'comment_text', $content, $comment ); //'<p>'.$content.'</p>'; //comment_text();
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php
                        if (!get_option('site_ajax_comment_switcher') && $is_ai_comment && $is_ai_pending) {
                    ?>
                        <ul class="children extend">
                            <div class="vcard magnetics ai" data-magnet-scale="1" data-magnet-step="0.015" id="comment-<?php echo $comment_ID; ?>" data-ai-pending="">
                                <a class="noslide avatar" rel="nofollow" href="" target="_blank">
                                <?php if (get_option('show_avatars')) echo '<img class="vimg" '.$lazysrc.'="'.match_mail_avatar('ai@2broear.com').'" width=50 height=50 alt="user_avatar" />'; ?>
                                <div class="vh" rootid="comment-<?php echo $comment_ID; ?>">
                                    <div class="vhead">
                                        <a class="vnick" rel="nofollow" href="" target="_blank">
                                            <em>2BER</em>
                                        </a>
                                        <span class="vsys vai">AI Comment #<?php echo $comment_ID; ?></span>
                                        <!--<span class="vsys useragent"> Comment Preview </span>-->
                                    </div>
                                    <div class="vmeta">
                                        <span class="vtime"><?php echo get_comment_time('Y-m-d'); ?></span>
                                    </div>
                                    <div class="vcontent">
                                        <a href="#comment-<?php echo $comment_ID; ?>">@<?php echo $comment_author; ?></a> , <p>Standby, AI is now responsing your request..<sup> （Come back later） </sup></p>
                                    </div>
                                </div>
                            </div>
                        </ul>
                    <?php
                        }
                    }
                    $wp_comment_args = array(
                    	'walker'            => null,
                    	'max_depth'         => '',
                    	'style'             => '',
                    	'callback'          => 'custom_comment',
                    	'end-callback'      => null,
                    	'type'              => 'comment',
                    	'reply_text'        => 'Reply',
                    	'page'              => '',
                    	'per_page'          => $per_page,  //$per_page caused $w_comments err
                    	'avatar_size'       => 50,
                    	'reverse_top_level' => null,  //set null for panel settings
                    	'reverse_children'  => null //true
                    );
                    $comments = get_comments(array(
            			'post_id' => $post_ID,
            			'status' => 'all', //Change this to the type of comments to be displayed
                        'order'   => 'ASC', //$comment_order
                        'orderby' => 'comment_date',
            		));
                    wp_list_comments($wp_comment_args, $comments);
                }
            }
        ?>
        </div>
    <?php
        if (have_comments()) { //$comment_count>=1
    ?>
        <nav class="pageSwitcher dev">
            <?php 
                if ($wp_ajax_comment_paginate) {
                    $load_class = 'loadmore';
                    if ($comment_count === $comments_all) {
                        $load_class = $load_class . ' disabled';
                        $text_loadmore = '已加载全部评论';
                    }
                    echo '<a href="javascript:;" class="' . $load_class . ' noslide magnetic glow" data-magnet-scale="1" data-magnet-step="0.15" data-click="0" data-load="'.$comment_count.'" data-counts="'.$comments_all.'" data-nonce="'.wp_create_nonce($post_ID."_comment_ajax_nonce").'">'.$text_loadmore.'</a>';
                } else {
                    // 上一页评论
                    function get_previous_comments_html( $label = '' ) {
                        if ( ! is_singular() ) {
                            return;
                        }
                        $page = get_query_var( 'cpage' );
                        if ( (int) $page <= 1 ) {
                            return;
                        }
                        $prevpage = (int) $page - 1;
                        if ( empty( $label ) ) {
                            $label = __( '&laquo; Older Comments' );
                        }
                        return '<span><a class="loadmore noslide wp magnetic glow" data-magnet-scale="1" data-magnet-step="0" href="' . esc_url( get_comments_pagenum_link( $prevpage ) ) . '" ' . apply_filters( 'previous_comments_link_attributes', '' ) . '><i class="icom"></i>' . preg_replace( '/&([^#])(?![a-z]{1,8};)/i', '&#038;$1', $label ) . '</a></span>';
                    }
                    // 下一页评论
                    function get_next_comments_html( $label = '', $max_page = 0 ) {
                        if ( ! is_singular() ) {
                            return;
                        }
                        $page = get_query_var( 'cpage' );
                        if ( ! $page ) {
                            $page = 1;
                        }
                        $nextpage = (int) $page + 1;
                        if ( empty( $max_page ) ) {
                            global $wp_query;
                            $max_page = $wp_query->max_num_comment_pages;
                            unset($wp_query);
                        }
                        if ( empty( $max_page ) ) {
                            $max_page = get_comment_pages_count();
                        }
                        if ( $nextpage > $max_page ) {
                            return;
                        }
                        if ( empty( $label ) ) {
                            $label = __( 'Newer Comments &raquo;' );
                        }
                        return '<span><a class="loadmore noslide wp magnetic glow" data-magnet-scale="1" data-magnet-step="0" href="' . esc_url( get_comments_pagenum_link( $nextpage, $max_page ) ) . '" ' . apply_filters( 'next_comments_link_attributes', '' ) . '>' . preg_replace( '/&([^#])(?![a-z]{1,8};)/i', '&#038;$1', $label ) . '<i class="icom left"></i></a></span>';
                    }
                    echo get_previous_comments_html("PREV COMMENTS");
                    echo get_next_comments_html("NEXT COMMENTS");
                }
            ?>
        </nav>
    <?php
        }
        if ($comment_allowed) {
    ?>
        <script type="text/javascript">
            const admin_md5mail = "<?php echo md5($admin_email); ?>"; //preset for wp_comment
            const comment_loads = <?php echo $per_page; ?>;
            const avatar_cdn = "<?php echo get_option('site_avatar_mirror'); ?>";
            const admin_ajax = "<?php echo admin_url('admin-ajax.php'); ?>";
            const placeholder = "<?php echo $placeholder; ?>";
    	    const vcomments = {
    	        dom: {
    	           // wrap: document.querySelector('.vwrap'),
    	            box: document.querySelector('#vcomments'), //.wp_comment_box form .userinfo
    	        },
                init: function(dom) {
                    this.dom = dom;
    	           // this.ctrls = document.querySelector('.vedit');
    	            this.vwrap = document.querySelector('.vwrap');
    	            this.vinfo = this.vwrap?.querySelector('.vheader');
    	            this.vtext = this.vwrap?.querySelector('textarea');
                    this.vcount = document.querySelector(".wp_comment_count");
    	            this.vlist = document.querySelector('.vlist');
    	            this.vbtn = document.querySelector("#pushBtn");
    	            this.vcanvas = document.getElementById('canvas');
    	            this.vctx = this.vcanvas?.getContext('2d');
                },
            };
            Object.setPrototypeOf(vcomments.init.prototype, {
                reply_obj: {
                    last_reply: null,
                    context: {
                        reply: '回复',
                        retry: 'Retry Reply',
                        loading: "加载中..",
                        comment_more: "加载更多评论",
                        comment_cancel: '取消回复',
                        comment_block: "您的评论被系统拒绝，请等待管理员审核！",
                        comment_repeat: '检测到重复评论，您似乎已经提交过这条评论了！', //'检测到重复评论，这条评论似乎已经被提交过了！'
                        comment_repeats: '检测到重复请求，2BER AI 已经为这篇文章生成过摘要了！',
                        comment_limit: '您提交评论的速度太快了，请稍后再发表评论。',
                        comment_limits: '该楼层下的 AI 回复数量已达上限，无法再发起新提问！',
                        comment_error: '抱歉，服务器错误，请稍后再试。',
                        comment_counter: '条评论',
                        comment_submit: '提交中..',
                        comment_loaded: '已加载全部评论',
                        turnstile_error: '重置 turnstile 发生错误！',
                        turnstile_waitting: '请等待或完成 turnstile 验证后评论！',
                        invalid_comment: '评论填写有误！',
                        invalid_nickname: '昵称填写有误！',
                        invalid_email: '邮箱格式有误！',
                        class_err: 'err',
                        class_replying: 'replying',
                        class_no_reply: 'disabled_reply',
                        class_disabled: 'disabled',
                        class_loading: 'vloading',
                        class_drawing: 'drawing',
                        emojis_bilibili: 'Bilibili 表情包',
                        emojis_heo: 'HEO 表情包',
                        emojis_bren: 'FB 表情包',
                        emojis_on: '打开表情',
                        emojis_off: '关闭表情',
                        canvas_on: '「 涂鸦画板 」',
                        canvas_off: '「 关闭画板 」',
                        canvas_eraser: '擦除',
                        canvas_erased: '取消擦除',
                    },
                    canvas: {
                        // vcanvas: document.getElementById('canvas'),
                        // vctx: this.vcanvas?.getContext('2d'),
                        // veditor: document.getElementById('veditor'),
                        eraser: document.getElementById('eraser'),
                        clear: document.getElementById('clear'),
                        number: document.getElementById('bold'),
                        color: document.getElementById('fill'),
                        vitual: new Image(),
                        width: 1102,
                        height: 322,
                        lineColor: "#000000",
                        lineBold: 5,
                        trigger: false,
                        drawCount: 0,
                        drawHistory: [],
                    },
                },
                move: function(down_x, down_y, move_x, move_y) {
                    if (this.reply_obj.canvas.trigger == true) {
                        this.vctx.lineTo(down_x, down_y);
                        this.vctx.lineTo(move_x, move_y);
                        this.vctx.clearRect(move_x, move_y, this.reply_obj.canvas.number.value, this.reply_obj.canvas.number.value)
                    } else {
                        this.vctx.beginPath();
                        this.vctx.lineTo(down_x, down_y);
                        this.vctx.lineTo(move_x, move_y);
                        this.vctx.stroke();
                    }
                },
                
                draw: function() {
                    const that = this;
                    this.vcanvas.onmousedown = (omd) => {
                        that.dom.classList.add(that.reply_obj.context.class_drawing);
                        let down_x = omd.offsetX,
                            down_y = omd.offsetY;
                
                        that.vcanvas.onmousemove = (omm) => {
                            let move_x = omm.offsetX,
                                move_y = omm.offsetY;
                            that.move(down_x, down_y, move_x, move_y);
                            down_x = move_x;
                            down_y = move_y;
                
                            that.vcanvas.onmouseup = () => {
                                that.move(down_x, down_y, move_x, move_y);
                                that.exportCanvas();
                            }
                        }
                        that.vcanvas.onmouseup = () => that.exportCanvas();
                    };
                
                    this.vcanvas.ontouchstart = (ots) => {
                        ots.preventDefault();
                        let boundingTopStart = that.vcanvas.getBoundingClientRect().top,
                            boundingLeftStart = that.vcanvas.getBoundingClientRect().left,
                            down_x = ots.touches[0].clientX - boundingLeftStart,
                            down_y = ots.touches[0].clientY - boundingTopStart;
                
                        that.vcanvas.ontouchmove = (otm) => {
                            otm.preventDefault();
                            let boundingTopMove = that.vcanvas.getBoundingClientRect().top,
                                boundingLeftMove = that.vcanvas.getBoundingClientRect().left,
                                move_x = otm.changedTouches[0].clientX - boundingLeftMove,
                                move_y = otm.changedTouches[0].clientY - boundingTopMove;
                
                            that.move(down_x, down_y, move_x, move_y);
                            down_x = move_x;
                            down_y = move_y;
                
                            that.vcanvas.ontouchend = () => {
                                that.move(down_x, down_y, move_x, move_y);
                                that.exportCanvas();
                            }
                        }
                    }
                },
                
                redraw: function() {
                    const canvasObj = this.reply_obj.canvas;
                    canvasObj.drawCount < canvasObj.drawHistory.length
                        ? canvasObj.drawCount++
                        : canvasObj.drawCount = canvasObj.drawHistory.length;
                
                    let stepfoward = canvasObj.drawHistory[canvasObj.drawCount - 1];
                    if (stepfoward != undefined) {
                        canvasObj.vitual.src = stepfoward;
                        this.currentCanvasBlobUrl = stepfoward;
                        this.setVText(stepfoward);
                        this.vtext.focus && this.vtext.focus();
                    }
                    this.clearCanvas();
                    canvasObj.vitual.onload = () => this.vctx.drawImage(canvasObj.vitual, 0, 0);
                },
                
                undraw: function() {
                    const canvasObj = this.reply_obj.canvas;
                    canvasObj.drawCount > 0 ? canvasObj.drawCount-- : canvasObj.drawCount = 0;
                
                    let stepback = canvasObj.drawHistory[canvasObj.drawCount - 1];
                    if (stepback != undefined) {
                        canvasObj.vitual.src = stepback;
                        this.currentCanvasBlobUrl = stepback;
                        this.setVText(stepback);
                        this.vtext.focus && this.vtext.focus();
                    } else {
                        this.currentCanvasBlobUrl = null;
                        this.setVText(null);
                        this.vtext.focus && this.vtext.focus();
                    }
                    this.clearCanvas();
                    canvasObj.vitual.onload = () => this.vctx.drawImage(canvasObj.vitual, 0, 0);
                },
                
                eraser: function(t) {
                    this.reply_obj.canvas.trigger == false
                        ? (this.reply_obj.canvas.trigger = true, t.innerText = this.reply_obj.context.canvas_erased)
                        : (this.reply_obj.canvas.trigger = false, t.innerText = this.reply_obj.context.canvas_eraser);
                },
                
                clears: function(focus = false) {
                    const canvasObj = this.reply_obj.canvas;
                
                    (canvasObj.drawHistory || []).forEach(url => {
                        if (/^blob:/i.test(url)) {
                            try { URL.revokeObjectURL(url); } catch (e) {}
                        }
                    });
                    canvasObj.drawHistory = [];
                    canvasObj.drawCount = 0;
                    this.currentCanvasBlobUrl = null;
                
                    (this.pastedImages || []).forEach(url => {
                        if (/^blob:/i.test(url)) {
                            try { URL.revokeObjectURL(url); } catch (e) {}
                        }
                    });
                    this.pastedImages = [];
                
                    this.clearCanvas();
                    this.setVText(null);
                    if (focus) this.vtext.focus && this.vtext.focus();
                },
                
                unbindCanvas: function() {
                    this.vcanvas.onmousedown = null;
                    this.vcanvas.onmousemove = null;
                    this.vcanvas.onmouseup = null;
                    this.vcanvas.ontouchstart = null;
                    this.vcanvas.ontouchmove = null;
                    this.vcanvas.ontouchend = null;
                },
                
                /* ---------------- 组合 vtext 内容 ---------------- */
                setVText: function(canvasUrl) {
                    const pasted = (this.pastedImages || []).map(function(url) {
                        return '<img src="' + url + '" />';
                    }).join('');
                    const canvasHtml = canvasUrl ? '<img id="draw" src="' + canvasUrl + '" />' : '';
                    this.vtext.value = pasted + canvasHtml;
                },
                
                /* ---------------- 绑定粘贴 ---------------- */
                bindPaste: function() {
                    if (!this.vtext || this._pasteBound) return;
                    this._pasteBound = true;
                    const that = this;
                    this.vtext.addEventListener('paste', function(e) {
                        that.handlePaste(e);
                    });
                },
                
                handlePaste: function(e) {
                    const cd = e.clipboardData || window.clipboardData;
                    if (!cd) return;
                
                    let files = [];
                
                    if (cd.items) {
                        for (let i = 0; i < cd.items.length; i++) {
                            const it = cd.items[i];
                            if (it.kind === 'file' && /^image\//i.test(it.type)) {
                                const f = it.getAsFile();
                                if (f) files.push(f);
                            }
                        }
                    }
                
                    if (!files.length && cd.files) {
                        for (let i = 0; i < cd.files.length; i++) {
                            if (/^image\//i.test(cd.files[i].type)) {
                                files.push(cd.files[i]);
                            }
                        }
                    }
                
                    if (!files.length) return;
                
                    e.preventDefault();
                
                    const MAX_TOTAL = 3;
                    const used = (this.pastedImages ? this.pastedImages.length : 0)
                        + (this.currentCanvasBlobUrl ? 1 : 0);
                    const remain = Math.max(0, MAX_TOTAL - used);
                    if (remain <= 0) {
                        alert('最多粘贴 ' + MAX_TOTAL + ' 张图片（含画板图）');
                        return;
                    }
                    files = files.slice(0, remain);
                
                    const that = this;
                    files.forEach(function(file) {
                        that.compressFileToBlobUrl(file, function(blobUrl) {
                            if (!blobUrl) return;
                            that.pastedImages = that.pastedImages || [];
                            that.pastedImages.push(blobUrl);
                            that.setVText(that.currentCanvasBlobUrl || null);
                        });
                    });
                },
                
                /* ---------------- 粘贴图片压缩为 blob URL ---------------- */
                compressFileToBlobUrl: function(file, callback) {
                    const MAX_W = 1600;
                    const MAX_H = 1600;
                    const MAX_PIXELS = 4000000;
                    const TARGET_BYTES = 150 * 1024;
                
                    let supportsWebp = false;
                    try {
                        const c = document.createElement('canvas');
                        supportsWebp = c.toDataURL('image/webp').indexOf('data:image/webp') === 0;
                    } catch (e) {}
                
                    const fmt = supportsWebp ? 'image/webp' : 'image/jpeg';
                    const quality = 0.78;
                
                    const srcUrl = URL.createObjectURL(file);
                    const img = new Image();
                
                    img.onload = function() {
                        URL.revokeObjectURL(srcUrl);
                
                        const sw = img.naturalWidth || img.width || 1;
                        const sh = img.naturalHeight || img.height || 1;
                
                        const scaleBySide = Math.min(1, MAX_W / sw, MAX_H / sh);
                        const scaleByPixels = Math.min(1, Math.sqrt(MAX_PIXELS / (sw * sh)));
                        const initialScale = Math.min(scaleBySide, scaleByPixels);
                
                        function encode(scale, q, attempt) {
                            const w = Math.max(1, Math.round(sw * scale));
                            const h = Math.max(1, Math.round(sh * scale));
                
                            const out = document.createElement('canvas');
                            out.width = w;
                            out.height = h;
                            const ctx = out.getContext('2d');
                
                            if (/jpe?g/i.test(fmt)) {
                                ctx.fillStyle = '#ffffff';
                                ctx.fillRect(0, 0, w, h);
                            }
                
                            ctx.imageSmoothingEnabled = true;
                            ctx.imageSmoothingQuality = 'high';
                            ctx.drawImage(img, 0, 0, w, h);
                
                            out.toBlob(function(blob) {
                                if (!blob) {
                                    out.width = out.height = 0;
                                    callback(null);
                                    return;
                                }
                
                                if (blob.size > TARGET_BYTES && q > 0.55) {
                                    out.width = out.height = 0;
                                    encode(scale, Math.max(0.55, q - 0.12), attempt + 1);
                                    return;
                                }
                                if (blob.size > TARGET_BYTES && q <= 0.55 && scale > 0.5 && attempt < 4) {
                                    out.width = out.height = 0;
                                    encode(scale * 0.82, 0.65, attempt + 1);
                                    return;
                                }
                
                                const blobUrl = URL.createObjectURL(blob);
                                out.width = out.height = 0;
                
                                console.log('粘贴图片压缩:', fmt, w + 'x' + h,
                                    Math.round(blob.size / 1024) + 'KB',
                                    'data64约', Math.round(blob.size * 4 / 3), '字符');
                
                                callback(blobUrl);
                            }, fmt, q);
                        }
                
                        encode(initialScale, quality, 0);
                    };
                
                    img.onerror = function() {
                        URL.revokeObjectURL(srcUrl);
                        callback(null);
                    };
                
                    img.src = srcUrl;
                },
                
                /* ---------------- 画板导出：以画板实时宽高为准 ---------------- */
                exportCanvas: function(filetype = 'image/webp', quality = 0.78) {
                    const that = this;
                    this.dom.classList.remove(this.reply_obj.context.class_drawing);
                    this.unbindCanvas();
                    this.draw();
                
                    const src = this.vcanvas;
                    const sw = src.width || src.clientWidth || 1;
                    const sh = src.height || src.clientHeight || 1;
                
                    const GUARD_SIDE = 1600;
                    const GUARD_PIXELS = 4000000;
                    const TARGET_BYTES = 80 * 1024;
                
                    const supportsWebp = (function () {
                        try {
                            const c = document.createElement('canvas');
                            return c.toDataURL('image/webp').indexOf('data:image/webp') === 0;
                        } catch (e) {
                            return false;
                        }
                    })();
                
                    let fmt = filetype;
                    if (!fmt || !/^image\/(png|jpe?g|webp)$/i.test(fmt) || /png/i.test(fmt)) {
                        fmt = supportsWebp ? 'image/webp' : 'image/jpeg';
                    }
                    if (/webp/i.test(fmt) && !supportsWebp) {
                        fmt = 'image/jpeg';
                    }
                
                    function encode(scale, q, attempt) {
                        let w = Math.max(1, Math.round(sw * scale));
                        let h = Math.max(1, Math.round(sh * scale));
                
                        const out = document.createElement('canvas');
                        out.width = w;
                        out.height = h;
                        const ctx = out.getContext('2d');
                
                        if (/jpe?g/i.test(fmt)) {
                            ctx.fillStyle = '#ffffff';
                            ctx.fillRect(0, 0, w, h);
                        }
                
                        ctx.imageSmoothingEnabled = true;
                        ctx.imageSmoothingQuality = 'high';
                        ctx.drawImage(src, 0, 0, w, h);
                
                        out.toBlob(function (blob) {
                            if (!blob) {
                                out.width = out.height = 0;
                                return;
                            }
                
                            if (blob.size > TARGET_BYTES && q > 0.55) {
                                out.width = out.height = 0;
                                encode(scale, Math.max(0.55, q - 0.12), attempt + 1);
                                return;
                            }
                            if (blob.size > TARGET_BYTES && q <= 0.55 && scale > 0.5 && attempt < 4) {
                                out.width = out.height = 0;
                                encode(scale * 0.82, 0.65, attempt + 1);
                                return;
                            }
                
                            const blobUrl = URL.createObjectURL(blob);
                            that.currentCanvasBlobUrl = blobUrl;
                            that.setVText(blobUrl);
                
                            that.reply_obj.canvas.drawCount = that.reply_obj.canvas.drawHistory.length + 1;
                            that.reply_obj.canvas.drawHistory.push(blobUrl);
                
                            console.log('导出:', fmt, out.width + 'x' + out.height,
                                        Math.round(blob.size / 1024) + 'KB',
                                        'data64约', Math.round(blob.size * 4 / 3), '字符');
                
                            out.width = out.height = 0;
                        }, fmt, q);
                    }
                
                    const scaleBySide = Math.min(1, GUARD_SIDE / sw, GUARD_SIDE / sh);
                    const scaleByPixels = Math.min(1, Math.sqrt(GUARD_PIXELS / (sw * sh)));
                    const initialScale = Math.min(scaleBySide, scaleByPixels);
                
                    encode(initialScale, quality, 0);
                },
                
                initCanvas: function(reinit = false) {
                    this.vcanvas.width = this.reply_obj.canvas.width;
                    this.vcanvas.height = this.reply_obj.canvas.height;
                    this.vcanvas.style = "cursor:crosshair;margin: 15px auto;display: block;border-radius:10px;";
                    this.vctx.lineCap = 'round';
                    this.reply_obj.canvas.number.style.border = "1px solid whitesmoke";
                    this.vctx.lineWidth = this.reply_obj.canvas.number.value = this.reply_obj.canvas.lineBold;
                    this.vctx.strokeStyle = this.reply_obj.canvas.color.value = this.reply_obj.canvas.lineColor;
                
                    this.pastedImages = this.pastedImages || [];
                    this.bindPaste();
                
                    if (reinit) return;
                    this.draw();
                },
                
                resizeCanvas: function(redraw = false) {
                    const canvas = this.vwrap.querySelector('.canvas_paint_board');
                    const canvasWidth = canvas.offsetWidth;
                    if (canvasWidth > 0 && canvasWidth !== this.reply_obj.canvas.width) {
                        this.reply_obj.canvas.width = canvasWidth;
                        this.initCanvas(true);
                        if (redraw) this.redraw();
                    }
                },
                
                clearCanvas: function() {
                    this.vctx.clearRect(0, 0, this.reply_obj.canvas.width, this.reply_obj.canvas.height);
                },
                
                filterComments: function(callback, comments) {
                    comments = comments || this.vtext.value;
                <?php
                    if (get_option('site_comment_blockoutside')) {
                ?>
                    const userLang = navigator.language || navigator.browserLanguage;
                    if (!userLang.match(/zh-CN|zh-HK|zh-MO|zh-TW/ig)) { ///china|hong kong|Taiwan/ig
                        callback?.(`Region Forbidden occured: ${comments}`, true);
                        return;
                    }
                <?php
                    }
                    $comment_blacklist = get_option('site_comment_blacklists');
                    if ($comment_blacklist) {
                ?>
                    const regBlack = new RegExp("<?php echo $comment_blacklist; ?>", 'g');
                    if (comments.match(regBlack)) {
                        callback?.(`Spam Comments contains: ${comments}`, true);
                        return;
                    }
                <?php
                    }
                ?>
                    // XSS filter
                    comments = comments.replace(/<script.*?>.*?<\/script>/gi,'');
                
                    // BLOB filter：逐个 blob URL 转 dataURL，按原顺序替换，全部完成后只回调一次
                    const blobRegex = /<img\b[^>]*\bsrc=(["'])(blob:[^"']+)\1[^>]*>/gi;
                    const blobItems = [];
                    comments.replace(blobRegex, function(match, quote, url) {
                        blobItems.push({ match: match, url: url });
                        return match;
                    });
                
                    if (!blobItems.length) {
                        callback?.(comments);
                        return;
                    }
                
                    Promise.all(blobItems.map(function(item) {
                        return new Promise(function(resolve) {
                            const xhr = new XMLHttpRequest();
                            xhr.responseType = 'blob';
                            xhr.onload = function() {
                                const recoveredBlob = xhr.response;
                                if (!recoveredBlob) {
                                    resolve('');
                                    return;
                                }
                                const reader = new FileReader();
                                reader.onload = function() {
                                    resolve(item.match.replace(item.url, function() {
                                        return reader.result;
                                    }));
                                };
                                reader.onerror = function() {
                                    resolve('');
                                };
                                reader.readAsDataURL(recoveredBlob);
                            };
                            xhr.onerror = function() {
                                resolve('');
                            };
                            xhr.open('GET', item.url);
                            xhr.send();
                        });
                    })).then(function(results) {
                        let i = 0;
                        const output = comments.replace(blobRegex, function() {
                            return results[i++];
                        });
                        callback?.(output);
                    });
                },
                
                toggleSwitch: function(target = null, btn = null, _text = '', text_ = '', callback) {
                    if (!target || !btn) return;
                    if (null !== btn.offsetParent) {  //btn.style.display === 'block'
                        btn.style.display = 'none';
                        if (_text) target.textContent = target.title = _text;
                    } else {
                        btn.style.display = 'block';
                        if (text_) target.textContent = target.title = text_;
                    }
                    callback?.();
                },
                
                arrReplacer: function(repStr, fromArr, toArr) {
                    if (!Array.isArray(fromArr) || !Array.isArray(toArr)) return repStr;
                    for (let i=0, j=fromArr.length; i<j; i++) {
                        repStr = repStr.split(fromArr[i].replace('"','')).join(toArr[i]);
                    }
                    return repStr
                },
                
            <?php 
                if ($cf_turnstile_wordpress) {
            ?>
                //*** Submit/reply comments logic !!global var:turnstile ***//
                resetTurnstile: function() {
                    if (!turnstile) { //this.vbtn
                        console.warn(this.reply_obj.context.turnstile_error, this.verify, turnstile); //this.vbtn
                        return;
                    }
                    // this.vbtn.dataset.token = "";
                    turnstile.reset(this.verify?.dataset?.tid || 'cf-chl-widget-xxxxx'); //this.vbtn.dataset?.tid
                },
                
                validTurnstileToken: function() { //this.vbtn.dataset.token
                    if (!this.verify?.value) {
                        alert(this.reply_obj.context.turnstile_waitting);
                        return false;
                    }
                    return true;
                },
            <?php
                }
                if ($wp_ajax_comment) {
            ?>
                cancelReply: function(t, redraw = false) {
                    if (!t && this.reply_obj.last_reply) t = this.reply_obj.last_reply; // case of cancel from successed submit
                    // clear last_reply state
                    if (t) {
                        t.textContent = this.reply_obj.context.reply;
                        t.classList.remove(this.reply_obj.context.class_replying);
                    }
                    // adopt last_reply dom
                    let adopt_node = document.adoptNode(this.vwrap), //comment_box
                        adopt_area = adopt_node.querySelector("textarea[name=comment]"),
                        adopt_submit = adopt_node.querySelector("button[type=submit]"),
                        remains_node = document.querySelector(".vwrap"); //wp_comment_box
                    // detect if adopt_node remains before manual-load-comments (adoptNode cache)
                    if(remains_node) remains_node.remove();
                    this.dom.insertBefore(adopt_node, this.vcount);  // reverse adopt
                    adopt_area.placeholder = placeholder;
                    this.class_switcher(adopt_node.querySelectorAll(`.${this.reply_obj.context.class_err}`), this.reply_obj.context.class_err, false); // adopt_area.classList.remove(this.reply_obj.context.class_err);
                    adopt_submit.dataset.cid = 0;
                    adopt_submit.removeAttribute('data-replyto');
                    // update real-time canvas size&&returns newest drawHistory
                    this.resizeCanvas(redraw);
                },
                
                class_switcher: function(els, cls, disabled = true) {
                    if (!els) return;
                    for (let i=0,eLen=els.length; eLen>i; i++) {
                        disabled ? els[i].classList.add(cls) : els[i].classList.remove(cls);
                    }
                },
                
            <?php
                }
            ?>
                childComments: function loop(childs) {
                    let output = "";
                    if (childs) {
                      //console.log(childs);  //Objects
                      childs = Object.values(childs);  //Objects to Array Object
                      //console.log(childs);  //Array Object
                      for(let i=0,childLen=childs.length;i<childLen;i++){
                          let child = childs[i],
                              id = child.comment_ID,
                              nick = child.comment_author,
                              link = child.comment_author_url,
                              email = child.comment_author_email,
                              parent = child.comment_parent,
                              content = child.comment_content,//strip_tags(child.comment_content),
                              user_agent =  '',
                              user_info = child._comment_userinfo,
                              user_outdated = user_info.url_outdated ? 1 : '',
                              is_ai_spam = child._comment_spam,
                              is_ai_reply = child.user_id == 9527,
                              is_thoughtful_reply = child._comment_thoughtful != 0,
                              is_private_reply = child._comment_private != 0,
                              vcard_tags = vcard_clss = '',
                              ai_spam = is_ai_spam ? `<span class="vedited vspam" title="@2BER：${is_ai_spam}">Spam</span>` : '',
                              admin_tag = email == admin_md5mail ? '<span class="vsys vadmin">admin</span>' : (is_ai_reply ? '' : `<span class="vsys vlevel" title="综合评级（互动数量/年限）" data-score="${user_info.lv_score}">${user_info.lv_output}</span>`),
                              is_auditing = child.comment_approved == '0',
                              is_approved = is_auditing ? '<span class="auditing vsys">待审核</span>' : '',
                              tips = is_ai_reply ? '追问AI无需@' : '回复ta的评论',
                              replytocom = is_auditing ? '' : `<a rel="nofollow" class="vat noslide comment-reply-link" title="${tips}" href="<?php $wp_ajax_paginate_only = $wp_ajax_comment_paginate&&!$wp_ajax_comment;echo $wp_ajax_paginate_only ? '${child._comment_replytocom}' : 'javascript:;'; ?>" data-commentid="${id}" data-postid="<?php echo $post_ID; ?>" data-belowelement="comment-${id}" data-respondelement="respond" data-replyto="${nick}" aria-label="正在回复给：@${nick}">回复</a>`;
                          if (is_auditing) content = '<small style="opacity:.5;display:block;">[ '+content+' ]</small>'; //${cururl}?replytocom=${id}#respond
                          if (is_ai_reply) {
                              vcard_clss += ' ai';
                              vcard_tags += `<span class="vsys vai">AI Comment #${id}</span>`;
                          } else {
                              user_agent = `<span class="vsys useragent">${child._comment_agent.browser} / ${child._comment_agent.system} ${child._comment_agent.system_version}</span>`;
                              if (is_thoughtful_reply) {
                                  vcard_clss += ' thoughtful';
                                  vcard_tags += `<span class="vsys vthoughtful" title="AI Powered @2BER">✨亮评 #${id}</span>`;
                              }
                              if (is_private_reply) {
                                  vcard_clss += ' private';
                                  vcard_tags += `<span class="vsys vprivate">Private</span>`;
                              }
                              if (is_ai_spam) vcard_clss += ' spam';
                          }
                          output += `<div class="vcard magnetic glow${vcard_clss}" data-ai-pending="${child.two_ber_ai_pending}" data-magnet-scale="1" data-magnet-step="0" id="comment-${id}"><a class="noslide avatar" rel="nofollow crossorigin" href="${link}" target="_blank" title="${user_info.tip_outdated}" data-outdated="${user_outdated}"><img class="vimg" src="${avatar_cdn+'avatar/'+email}" width="50" height="50" alt="user_avatar"> </a><div class="vh" rootid="comment-${parent}"><div class="vhead"><a class="vnick" rel="nofollow crossorigin" href="${link}" target="_blank" data-outdated="${user_outdated}"><em>${nick}</em></a>${admin_tag + is_approved + user_agent + vcard_tags}</div><div class="vmeta"><span class="vtime">${child.comment_date.slice(0, 10)}</span>${ai_spam + replytocom}</div><div class="vcontent"><p><a href="#comment-${parent}">@${child._comment_reply}</a> , ${content}</p></div></div></div>` + loop(child._comment_childs);
                       }
                    }
                    return output;
                },
                
            });
            
            Object.defineProperty(vcomments.init.prototype, 'dispatchEvents', {
                value: function() {
                    const that = this;
                <?php
                    if (get_option('site_comment_autofill')) {
                ?>
                    // Realtime Avatar & Info
                    (function() {
                        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                              email = that.vinfo.querySelector('input[type=email]'),
                              avatar = that.vinfo.querySelector('.avatar .user'); //img.avatar
                        if (!email || !avatar) {
                            // console.log(that.dom, email, avatar);
                            that.realtime_fields = that.vinfo;
                            throw new Error('email-field not exist, fallback to preset node..');
                        }
                        // email.dataset.mail = email.value.toLowerCase();
                        email.onchange = async function(e) {
                            let mail = this.value.toLowerCase();
                            // if (mail === this.dataset.mail) return;
                            if (!regex.test(mail)) {
                                console.log('invalid email.');
                                return;
                            }
                            // send_ajax_request("get", '<?php echo custom_cdn_src('default', true).'/plugin/gravatar.php' ?>?jump=0&email='+mail, false, (res)=>{
                            //     try{
                            //         let resed = JSON.parse(res);
                            //         resed.code==200 ? avatar.setAttribute('src',resed.msg) : console.warn(resed.err);
                            //     }catch(e){
                            //         avatar.setAttribute('src',res);
                            //     }
                            // });
                            const res = await fetch(`/wp-json/comment-info/v1/by-email?email=${encodeURIComponent(mail)}`);
                            const data = await res.json();
                        
                            // 自动填充昵称、网址
                            if (data.name) that.vinfo.querySelector("input[name=author]").value = data.name;
                            if (data.url) that.vinfo.querySelector("input[name=url]").value = data.url;
                        
                            // 更新头像
                            avatar.src = data.avatar_url; //if (data.avatar_url) 
                        }
                    })();
                <?php
                    }
                ?>
                    // Realtime Changes
                    bindEventClick(this.dom, '', function(t, e) {
                        if (!t.id) return;
                        switch (t.id) {
                            case 'fill':
                                that.vctx.strokeStyle = that.reply_obj.canvas.lineColor = t.value;
                                break;
                            case 'bold':
                                t.value <= 1 ? (t.value = 1, that.vctx.lineWidth = 1) : that.vctx.lineWidth = that.reply_obj.canvas.lineBold = t.value;
                                break;
                            default:
                                // console.log(t.value)
                        }
                    }, 'oninput');
            <?php
                if ($wp_ajax_comment) {
                    if ($ai_comment) {
            ?>
                    // filter ai-reply comments
                    function handle_ai_comments(comment_id, process, callback, busy, max = 30, attempts = 0) {
                        // send_ajax_request("get", `/wp-json/two-ber/v1/ai-reply-status?comment_id=${comment_id}`, false, (data)=> {
                        fetch(`/wp-json/two-ber/v1/ai-reply-status?comment_id=${comment_id}`)
                        .then(res => res.json())
                        .then(data => {
                            callback?.(data);
                            if (data.status === 'processing' && attempts < max) {
                                setTimeout(() => {
                                    ++attempts;
                                    console.log(`ai-reply-status: ${data.status}（${attempts}/${max}）`);
                                    process(attempts, max);
                                    handle_ai_comments(comment_id, process, callback, busy, max, attempts);
                                    if (attempts == max) {
                                        console.warn('Empty Responsed, AI is busy now..');
                                        busy?.(comment_id, data);
                                    }
                                }, 2000);
                            } else if (data.status === 'completed') {
                                console.log(data);
                            } else if (data.status === 'error') {
                                alert(data.reason);
                            }
                        });
                    }
            <?php
                    }
                    if ($words_typer) {
            ?>
                    /**
                     * 打字机效果
                     * @param {HTMLElement} el        - 目标元素
                     * @param {string}      str      - 要输出的字符串
                     * @param {number}      speed    - 每个字符的间隔时间（毫秒）
                     * @param {boolean}     replace  - true: 替换模式（原字符逐个替换为 str 的字符）；
                     *                                 false: 追加模式（先清空再逐个追加）
                     * @returns {Promise<void>}
                     */
                    function words_typer(el, str, speed = 100, replace = false) {
                        // ---------- 参数校验 ----------
                        if (!(el instanceof HTMLElement)) {
                            console.warn('words_typer: 第一个参数必须为 HTMLElement');
                            return Promise.reject(new Error('Invalid element'));
                        }
                    
                        if (typeof str !== 'string' || str.trim() === '') {
                            console.warn('words_typer: 字符串无效，使用占位文本');
                            str = 'invalid string or NULL Responsed.';
                        }
                    
                        // ---------- 清除之前的定时器 ----------
                        if (el._typerTimer) {
                            el._typerTimer.forEach(timer => clearTimeout(timer));
                            el._typerTimer = [];
                        }
                        el._typerTimer = []; // 存储本次所有定时器
                    
                        // 辅助：延迟函数
                        const wait = (ms) => new Promise(resolve => {
                            const timer = setTimeout(resolve, ms);
                            el._typerTimer.push(timer);
                        });
                    
                        // ---------- 移除加载状态 ----------
                        el.classList.remove('load', 'done');
                    
                        // ---------- 第一阶段：清空（或保留）原有内容 ----------
                        const originalText = el.textContent;
                    
                        return (async () => {
                            try {
                                // ---------- 模式判断 ----------
                                if (!replace) {
                                    // ---------- 追加模式 ----------
                                    // 1. 删除原有文本（如果非空）
                                    if (originalText.length > 0) {
                                        const chars = originalText.split('');
                                        for (let i = chars.length - 1; i >= 0; i--) {
                                            chars.pop();
                                            el.textContent = chars.join('');
                                            await wait(5); // 删除速度固定为 5ms，可调整
                                        }
                                    }
                    
                                    // 2. 逐个追加新字符
                                    for (let i = 0; i < str.length; i++) {
                                        el.textContent += str[i];
                                        await wait(speed);
                                    }
                    
                                    // 3. 标记完成
                                    el.classList.add('done');
                                    return;
                                }
                    
                                // ---------- 替换模式 ----------
                                // 将原文本转为数组
                                let currentChars = originalText.split('');
                                const targetChars = str.split('');
                    
                                // 确定最大长度
                                const maxLen = Math.max(currentChars.length, targetChars.length);
                    
                                for (let i = 0; i < maxLen; i++) {
                                    // 如果当前索引超出原长度，则追加新字符
                                    if (i >= currentChars.length) {
                                        currentChars.push(targetChars[i]);
                                    }
                                    // 如果目标索引超出目标长度，则删除多余字符
                                    else if (i >= targetChars.length) {
                                        currentChars.pop();
                                    }
                                    // 否则替换对应位置的字符
                                    else {
                                        currentChars[i] = targetChars[i];
                                    }
                    
                                    el.textContent = currentChars.join('');
                                    await wait(speed);
                                }
                    
                                // 标记完成
                                el.classList.add('done');
                    
                            } catch (error) {
                                console.error('打字效果出错:', error);
                                throw error;
                            }
                        })();
                    }
            <?php
                    }
                }
            ?>
                    // Realtime Clicks
                    bindEventClick(this.dom, '', function(t, e) {
                        if (t.id) {
                            switch (t.id) {
                                case 'undraw':
                                    that.undraw();
                                    break;
                                case 'redraw':
                                    that.redraw();
                                    break;
                                case 'eraser':
                                    that.eraser(t);
                                    break;
                                case 'clear':
                                    that.clears(true);
                                    break;
                                default:
                                    // console.log(t)
                            }
                        }
                        
                        switch (true) {
                            // emojis switch
                            case t.classList.contains('emoji_sw'):
                                that.vwrap.querySelectorAll('.emojis').forEach((emoji)=> emoji.style.display = 'none');
                                that.vwrap.querySelector('.' + t.dataset.emoji).style.display = 'block';
                                that.vwrap.querySelector('.ESwitch-btn u').textContent = t.textContent;
                                break;
                            // emojis
                            case t.classList.contains('vemoji'):
                                let vtext_value = that.vtext.value,
                                    vtext_quote = vtext_value.match(<?php echo $third_cmt == 'Wordpress' ? '/^(.*?)(<blockquote class="vquotes">.*?<\/q><\/blockquote>)/s' :'/^([\s\S]*?)\n([\s\S]*)$/'; ?>);
                                if (vtext_quote) {
                                    that.vtext.value = `${vtext_quote[1]}<img src="${t.src}" alt="emoji" />\n${vtext_quote[2]}`;
                                    let srange = that.vtext.value.indexOf('<?php echo $third_cmt ? '<blockquote class="vquotes">' : '\n';?>') - 1;
                                    that.vtext.setSelectionRange(srange, srange);
                                    that.vtext.focus();
                                } else {
                                    // that.vtext.value += `<img src="${t.src}" alt="emoji" />`;
                                    that.vtext.value += ` ${t.dataset.map} `;
                                    that.vtext.focus();
                                }
                                break;
                            // // vedit ue tools
                            // case t.classList.contains('ESwitch-btn'):
                            //     const emojis = that.vwrap.querySelectorAll('.emojis');
                            //     emojis.forEach((emoji)=> that.toggleSwitch(t, emoji, 
                            //         that.reply_obj.context.emojis_<?php //echo $emojis_switch[0]; ?>, 
                            //         that.reply_obj.context.emojis_<?php //echo $emojis_default[0]; ?>
                            //     ));
                            //     break;
                            // // bug on switch ESwitch-btn when emojis closed;
                            // case t.classList.contains('vemoji-btn'):
                            //     const vemojis = that.vwrap.querySelector('.vemojis');
                            //     that.toggleSwitch(t, vemojis, that.reply_obj.context.emojis_on, that.reply_obj.context.emojis_off);
                            //     break;
                            case t.classList.contains('painting-btn'):
                                const canvas = that.vwrap.querySelector('.canvas_paint_board');
                                that.toggleSwitch(t, canvas, that.reply_obj.context.canvas_on, that.reply_obj.context.canvas_off, ()=> {
                                    that.resizeCanvas();
                                });
                                break;
                            default:
                                console.debug(t);
                                // code
                        }
                        /**
                         * children comment extends
                         * logic
                         * 
                         **/
                        if (t.classList.contains('extend_addon')) {
                            t.parentNode.classList.remove('overview');
                            t.remove();
                        }
                        /**
                        * 
                        * load more
                        * logic
                        * 
                        **/
                        if (t.classList.contains("loadmore")) {
                            let years = t.dataset.year,
                                loads = parseInt(t.dataset.load),
                                counts = parseInt(t.dataset.counts),
                                clicks = parseInt(t.dataset.click);
                            if (loads >= counts) {
                                t.classList.add(that.reply_obj.context.class_disabled);
                                t.innerText = that.reply_obj.context.comment_loaded;
                                // return;
                            } else {
                                clicks++;
                                t.innerText = ''; //that.reply_obj.context.loading
                                t.parentNode.classList.add(that.reply_obj.context.class_loading);
                                t.classList.add(that.reply_obj.context.class_disabled);
                                t.setAttribute('data-click', clicks);
                                send_ajax_request("post", admin_ajax, parse_ajax_parameter({
                                        "action": "ajaxLoadComments",
                                        "pid": <?php echo $post_ID; ?>, 
                                        "limit": comment_loads,
                                        "offset": comment_loads * clicks,
                                        // "parent": 0,
                                        _ajax_nonce: t.dataset.nonce,
                                    }, true), function(res){
                                        var posts_array = JSON.parse(res),
                                            posts_count = posts_array.length,
                                            loads_count = loads + posts_count;
                                        t.innerText = that.reply_obj.context.comment_more;
                                        t.parentNode.classList.remove(that.reply_obj.context.class_loading);
                                        t.classList.remove(that.reply_obj.context.class_disabled);
                                        loads_count>=counts ? t.setAttribute('data-load', counts) :  t.setAttribute('data-load', loads_count);  // update current loaded(limit judge)
                                        for (let i=0; i<posts_count; i++) {
                                            let each_comment = posts_array[i],
                                                id = each_comment.comment_ID,
                                                nick = each_comment.comment_author,
                                                link = each_comment.comment_author_url,
                                                md5mail = each_comment.comment_author_email,
                                                childs = each_comment._comment_childs,
                                                user_agent = '',
                                                user_info = each_comment._comment_userinfo,
                                                user_outdated = user_info.url_outdated ? 1 : '',
                                                content = each_comment.comment_content,//strip_tags(each_comment.comment_content),
                                                childs_limits = 3,
                                                childs_counts = each_comment.comment_counts,  // marked for overview limits
                                                childs_overview = childs_counts > childs_limits,
                                                overview_class = childs_overview ? ' overview' : '',
                                                overview_button = childs_overview ? `<button class="vbtn extend_addon magnetic glow" style="">展开 ${childs_counts - childs_limits} 条评论</button>` : '',
                                                if_child = childs ? `<ul class="children${overview_class}" data-cpid="${id}">${that.childComments(childs) + overview_button}</ul>` : '',
                                                is_ai_spam = each_comment._comment_spam,
                                                is_ai_reply = each_comment.user_id == 9527,
                                                is_thoughtful_reply = each_comment._comment_thoughtful != 0,
                                                is_private_reply = each_comment._comment_private != 0,
                                                ai_spam = is_ai_spam ? `<span class="vedited vspam" title="@2BER：${is_ai_spam}">Spam</span>` : '',
                                                vcard_tags = '',
                                                admin_tag = md5mail == admin_md5mail ? '<span class="vsys vadmin">admin</span>' : (is_ai_reply ? '' : `<span class="vsys vlevel" title="综合评级（互动数量/年限）" data-score="${user_info.lv_score}">${user_info.lv_output}</span>`),
                                                is_auditing = each_comment.comment_approved == '0',
                                                is_approved = is_auditing ? '<span class="vsys auditing">待审核</span>' : '',
                                                tips = is_ai_reply ? '追问AI无需@' : '回复ta的评论',
                                                replytocom = is_auditing ? '' : `<a rel="nofollow" class="vat noslide comment-reply-link" title="${tips}" href="<?php echo $wp_ajax_paginate_only ? '${each_comment._comment_replytocom}' : 'javascript:;'; ?>" data-commentid="${id}" data-postid="<?php echo $post_ID; ?>" data-belowelement="comment-${id}" data-respondelement="respond" data-replyto="${nick}" aria-label="正在回复给：@${nick}">回复</a>`;
                                            var appendList = document.createElement("div");
                                            // DO NOT use comment_list.innerHTML, innerHTML will refresh dom list (caused: binded event lose efficacy)
                                            appendList.id = "comments-"+id;
                                            // appendList.classList.add('magnetics');
                                            if (is_auditing) content = '<small style="opacity:.5;display:block;">[ '+content+' ]</small>'; //${cururl}?replytocom=${id}#respond
                                            if (is_ai_reply) {
                                                vcard_tags += `<span class="vsys vai">AI Comment #${id}</span>`;
                                                appendList.classList.add('ai');
                                            } else {
                                                  user_agent = `<span class="vsys useragent">${each_comment._comment_agent.browser} / ${each_comment._comment_agent.system} ${each_comment._comment_agent.system_version}</span>`;
                                                  if (is_thoughtful_reply) {
                                                      appendList.classList.add('thoughtful');
                                                      vcard_tags += `<span class="vsys vthoughtful" title="AI Powered @2BER">✨亮评 #${id}</span>`;
                                                  }
                                                  if (is_private_reply) {
                                                      appendList.classList.add('private');
                                                      vcard_tags += `<span class="vsys vprivate">Private</span>`;
                                                  }
                                                  if (is_ai_spam) appendList.classList.add('spam');
                                            }
                                            appendList.dataset.aiPending = each_comment.two_ber_ai_pending;
                                            appendList.dataset.magnetScale = '1';
                                            appendList.dataset.magnetStep = "0";
                                            appendList.classList.add("vcard", 'magnetic', 'glow'); //wp_comments
                                            appendList.innerHTML += `<a class="noslide avatar" rel="nofollow crossorigin" href="${link}" target="_blank" title="${user_info.tip_outdated}" data-outdated="${user_outdated}"> <img class="vimg" src="${avatar_cdn+'avatar/'+md5mail}" width="50" height="50" alt="user_avatar"> </a> <div class="vh" rootid="${each_comment.comment_parent}"> <div class="vhead"> <a class="vnick" rel="nofollow crossorigin" href="${link}" target="_blank" data-outdated="${user_outdated}"> <em>${nick}</em> </a> ${admin_tag + is_approved + user_agent + vcard_tags}</div> <div class="vmeta"> <span class="vtime">${each_comment.comment_date.slice(0, 10)}</span>${ai_spam + replytocom} </div> <div class="vcontent"> <p>${content}</p> </div> </div>`; //${if_child}
                                            that.vlist.appendChild(appendList);
                                            that.vlist.innerHTML += if_child;
                                        }
                                        // compare updated load counts
                                        if(parseInt(t.dataset.load)>=counts){
                                            t.innerText = that.reply_obj.context.comment_loaded;
                                            t.classList.add(that.reply_obj.context.class_disabled);
                                        }
                                    }
                                );
                            }
                        }
                <?php
                    if ($wp_ajax_comment) {
                ?>
                        /**
                        * comment reply handler
                        * logic
                        * 
                        **/
                        (function() {
                            // normal reply
                            if (t.classList.contains(that.reply_obj.context.class_replying)) {
                                that.cancelReply(t, true);
                                return;
                            };
                            if (t.classList.contains('comment-reply-link')) {
                            <?php 
                                // return-reply(inside func) on turnstile-enabled with invalid TurnstileToken
                                if ($cf_turnstile_wordpress) echo 'if (!that.validTurnstileToken()) return;'; 
                            ?>
                                // clear states
                                if (that.reply_obj.last_reply) {
                                    that.reply_obj.last_reply.textContent = that.reply_obj.context.reply;
                                    that.reply_obj.last_reply.classList.remove(that.reply_obj.context.class_replying);
                                }
                                that.reply_obj.last_reply = t; // record last reply dom
                                t.textContent = that.reply_obj.context.comment_cancel;
                                t.classList.add(that.reply_obj.context.class_replying);  //disable(current-reply) adopt
                                let adopt_node = document.adoptNode(that.vwrap),  //comment_box
                                    adopt_area = adopt_node.querySelector("textarea[name=comment]"),
                                    adopt_submit = adopt_node.querySelector("button[type=submit]"),
                                    remains_node = document.querySelector(".vwrap"); //wp_comment_box
                                // detect if adopt_node remains before manual-load-comments (adoptNode cache)
                                if(remains_node) remains_node.remove();
                                getParByCls(t, "vh").appendChild(adopt_node);  // append adopt node/vcontent
                                adopt_area.placeholder = "正在回复给：@"+t.dataset.replyto;
                                adopt_area.focus();
                                that.class_switcher(adopt_node.querySelectorAll(`.${that.reply_obj.context.class_err}`), that.reply_obj.context.class_err, false); // adopt_area.classList.remove(that.reply_obj.context.class_err);
                                adopt_submit.dataset.cid = t.dataset.commentid;
                                adopt_submit.dataset.replyto = t.dataset.replyto;
                                // that.cancelReply(t, true);  // comments return
                                // update real-time canvas size&&returns newest drawHistory
                                that.resizeCanvas(true);
                            };
                            // retry ai reply
                            if (t.classList.contains('comment-retry-link')) {
                                t.classList.remove('comment-retry-link'); // disable retry
                                const commentId = t.dataset.commentid;
                                const ai_comments = getParByCls(t, 'vcard'); //t.parentNode.parentNode
                                const vcontent = ai_comments.querySelector(".vcontent p");
                                let standby_context = `Standby, AI is now retrying your request..`;
                                let failure_context = 'Failed on retry AI reply, Please try again later..';
                                <?php echo $words_typer ? 'words_typer(vcontent, standby_context, 25, "' . $shuffle_typer . '");' : 'vcontent.textContent = standby_context;'; ?>
                                function enableLink(cls = 'comment-retry-link', ctx = '', data) {
                                    t.classList.add(cls);
                                    t.textContent = t.value = ctx ? ctx : that.reply_obj.context.retry;
                                    if (data) {
                                        t.dataset.commentid = data.reply_id;
                                        t.dataset.belowelement = 'comment-' + data.reply_id;
                                    }
                                }
                                fetch(`/wp-json/two-ber/v1/ai-retry?comment_id=${commentId}&_wpnonce=${t.dataset.nonce}`)
                                .then(res => res.json())
                                .then(data => {
                                    if (data.cached) {
                                        <?php echo $output_success = $words_typer ? 'words_typer(vcontent, data.reply_content, 25, "' . $shuffle_typer . '");' : 'vcontent.textContent = data.reply_content;'; ?>
                                        // enable normal-reply
                                        enableLink('comment-reply-link', that.reply_obj.context.reply, data);
                                    } else if (data.scheduled) {
                                        handle_ai_comments(commentId, (attempts, max)=> {
                                            if (!vcontent) return;
                                            // direct updates, no need for words_typer.
                                            vcontent.textContent = standby_context + `（${max - attempts}）`;
                                        }, (data)=> {
                                            if (data.status === 'completed') {
                                                <?php echo $output_success; ?>
                                                // enable normal-reply (update replied commentid)
                                                enableLink('comment-reply-link', that.reply_obj.context.reply, data);
                                            } else if (data.status === 'error') {
                                                <?php echo $output_failure = $words_typer ? 'words_typer(vcontent, data.reason, 25, "' . $shuffle_typer . '");' : 'vcontent.textContent = data.reason;'; ?>
                                                enableLink();  // enable retry
                                            } else if (data.status === 'none') {
                                                <?php echo $output_failure = $words_typer ? 'words_typer(vcontent, failure_context, 25, "' . $shuffle_typer . '");' : 'vcontent.textContent = failure_context;'; ?>
                                                enableLink();  // enable retry
                                            }
                                        }, ()=> {
                                            <?php echo $output_failure; ?>
                                            enableLink();  // enable retry
                                        });
                                    }
                                })
                                .catch((error) => {
                                    console.warn(error);
                                    enableLink();  // enable retry
                                })
                                // .finally(() => {});
                            };
                        })();
                        /**
                         * comment submit handler
                         * logic
                         * 
                         **/
                        if (t.classList.contains('submit_btn')) {
                            e.preventDefault();  // prevent form submit
                            const comment = that.vtext;
                            const author = that.vinfo.querySelector("input[name=author]");
                            const email = that.vinfo.querySelector("input[name=email]");
                            let a_val = author.value,
                                e_val = email.value,
                                c_val = comment.value,
                                comment_pid = t.dataset.cid,
                                comment_cid = t.dataset.pid;
                            <?php 
                                if (get_option( 'require_name_email' )) {
                            ?>
                                const e_reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/,
                                      t_fuc = function(str){
                                          let trim = str.replace(/^\s+|\s+$/g,"").replace( /^\s*/, '');
                                          return trim ? trim : false;
                                      },
                                      c_err = function(el,msg){
                                          el.setAttribute('placeholder', msg)
                                          el.focus();
                                          el.classList.add(that.reply_obj.context.class_err);
                                          el.oninput=function(){
                                              this.value ? this.classList.remove(that.reply_obj.context.class_err) : this.oninput=null;
                                          };
                                      };
                                if(!t_fuc(c_val)) c_err(comment, that.reply_obj.context.invalid_comment);
                                if(!t_fuc(a_val)) c_err(author, that.reply_obj.context.invalid_nickname);
                                if(!e_reg.test(e_val)) c_err(email, that.reply_obj.context.invalid_email);
                                if(!t_fuc(c_val) || !t_fuc(a_val) || !e_reg.test(e_val)){
                                    return;
                                }
                            <?php 
                                }
                            ?>
                            (function(t) {
                            <?php 
                                if ($cf_turnstile_wordpress) echo 'if (!that.validTurnstileToken()) return;';  // return-reply(inside func) on turnstile-enabled with invalid TurnstileToken
                            ?>
                                t.textContent = t.value = that.reply_obj.context.comment_submit;
                                that.dom.classList.add(that.reply_obj.context.class_no_reply);  //disable reply
                                //.
                                that.filterComments((filter_c_val, filter_exit)=> {
                                    if (filter_exit) {
                                        alert(filter_c_val);
                                        t.textContent = t.value = "<?php echo $text_submit; ?>";
                                        that.dom.classList.remove(that.reply_obj.context.class_no_reply);  //disable reply
                                        return;
                                    }
                                    that.clears(); // clear canvas
                                    // fetch('/wp-json/wp/v2/comments', {
                                    //     method: 'POST',
                                    //     headers: {
                                    //         'Content-Type': 'application/json',
                                    //         'X-WP-Nonce': t.dataset.nonce  // 需前端传入
                                    //     },
                                    //     body: JSON.stringify({
                                    //         content: encodeURIComponent(filter_c_val),
                                    //         author_name: a_val,
                                    //         author_url: that.vinfo.querySelector("input[name=url]").value,
                                    //         author_email: e_val,
                                    //         post: comment_cid,
                                    //         parent: comment_pid || 0,
                                    //         "cf-turnstile-response": that.verify?.value, //t.dataset.token,
                                    //     })
                                    // })
                                    // .then(res => res.json())
                                    // .then(data => {
                                    //     // 直接拿到 comment_id
                                    //     let reply_comment_id = data.id;
                                    // });
                                    send_ajax_request("post", "<?php echo esc_url(home_url('')) . '/wp-comments-post.php'; //admin_url('admin-ajax.php');// ?>", 
                                        parse_ajax_parameter({
                                            "comment": encodeURIComponent(filter_c_val),
                                            "author": a_val,
                                            "email": e_val,
                                            "url": that.vinfo.querySelector("input[name=url]").value,
                                            "comment_post_ID": comment_cid,
                                            "comment_parent": comment_pid,
                                            "cf-turnstile-response": that.verify?.value, //t.dataset.token,
                                            "is_private_comment": that.vwrap.querySelector("input#is_private_comment").checked ? 1 : '',
                                            'comment_nonce': t.dataset.nonce,
                                        }, true), function(res, result) {
                                            const no_comment = that.vlist.querySelector('.no_comment');
                                            const responseId = result.responseURL.match(/comment_id=(\d+)/);
                                            let container = document.createElement('div');
                                            let reply_comment_id = responseId && responseId[1] ? responseId[1] : 0;
                                            if (no_comment) no_comment.remove();
                                            // console.log(responseId, reply_comment_id)
                                            function appendComment(comment, ai_comments = false) {
                                                const inside_child_reply = getParByCls(t, 'children'),
                                                      check_child_reply = getParByCls(t, 'vcard'); //wp_comments
                                                let wrap_ul = document.createElement("ul");
                                                wrap_ul.className = 'children';
                                                wrap_ul.dataset.cpid = comment_pid;
                                                if (inside_child_reply) {
                                                    inside_child_reply.appendChild(comment);  // inside loaded-children list reply
                                                } else {
                                                    let outside_child_list = check_child_reply?.nextElementSibling;
                                                    if (check_child_reply) {
                                                        // console.log('is check_child_reply');
                                                        if (outside_child_list && outside_child_list.classList.contains('children')){
                                                            outside_child_list.appendChild(comment);  // child-list exist (case: child-list next to wp_comments)
                                                        } else {
                                                            // create children list (case: new reply to parent comment)
                                                            wrap_ul.appendChild(comment);
                                                            that.vlist.insertBefore(wrap_ul, outside_child_list);  // (insert next to wp_comments)
                                                        }
                                                    } else {
                                                        // console.log('is direct insert');
                                                        that.vlist.insertBefore(comment, that.vlist.firstElementChild);
                                                    }
                                                    //update comment_count at level-0 submit
                                                    let vcounts = that.vcount ? parseInt(that.vcount.innerText) : 0;
                                                    if (vcounts) that.vcount.innerHTML = `<strong id="count"> ${(vcounts+1)}</strong> ${that.reply_obj.context.comment_counter}`;
                                                }
                                            }
                                            function handleComment() {
                                                container.innerHTML = res;
                                                // !!!bad selector on comment_order changed while comment_pid===0!!!
                                                let reply_comment = +comment_pid === 0 ? container.querySelector(`.v .vlist .vcard`) : container.querySelector(`.v .vlist .vcard#comment-${comment_pid}`).nextElementSibling;
                                                // console.log(container, reply_comment);
                                                // update reply_comment on child-reply for newest comment id (classList detects for $wp_ajax_comment_paginate disabled)
                                                if (reply_comment.dataset.cpid || reply_comment.classList.contains('children')) reply_comment = reply_comment.lastElementChild;
                                                // reply_comment_id = reply_comment.id.match(/\d+/)[0];
                                                let comment_info = '<span class="auditing vsys"> Awaiting </span>',
                                                    replytocom = reply_comment.classList.contains('auditing') ? '' : `<a rel="nofollow" class="vat noslide comment-reply-link" title="回复ta的评论" href="javascript:void(0);" data-commentid="${reply_comment_id}" data-postid="${comment_cid}" data-belowelement="comment-${reply_comment_id}" data-respondelement="respond">回复</a>`, //reply_comment.dataset.aiPending
                                                    temp_comment = document.createElement("div"),
                                                    comment_replyto = t.dataset.replyto ? '<a href="#comment-'+comment_pid+'">@'+t.dataset.replyto+'</a> , ' : '';
                                                if (a_val=="<?php echo $user_name; ?>" && e_val=="<?php echo $user_mail; ?>") {
                                                    if (admin_md5mail=="<?php echo md5($user_mail); ?>") comment_info =  '<span class="vsys vadmin">admin</span>';
                                                }
                                                temp_comment.id = 'comment-' + reply_comment_id;
                                                temp_comment.className = 'vcard magnetic glow comment_preview'; //wp_comments
                                                temp_comment.dataset.magnetScale = 1;
                                                temp_comment.dataset.magnetStep = 0;
                                                temp_comment.innerHTML = `<a class="noslide avatar" rel="nofollow" href="" target="_blank"> <img class="vimg" src="${that.vinfo.querySelector('.avatar img').src}" width="50" height="50" alt="user_avatar"> </a> <div class="vh" rootid=""> <div class="vhead"> <a class="vnick" rel="nofollow" href="" target="_blank"> <em>${a_val}</em> </a> ${comment_info}<span class="vsys useragent"> Comment Preview </span></div> <div class="vmeta"> <span class="vtime">${new Date().toLocaleString()}</span>${replytocom}</div> <div class="vcontent"> <p>${comment_replyto} ${filter_c_val}</p> </div> </div>`;
                                                // console.log(temp_comment);
                                                let comment_nick = temp_comment.querySelector('.vnick em');
                                                let reply_link = temp_comment.querySelector('.comment-reply-link');
                                                appendComment(temp_comment);  // appen preview comments
                                            <?php
                                                if ($ai_comment) {
                                            ?>
                                                /**
                                                 * 
                                                 * check ai-reply 
                                                 * status
                                                 * 
                                                 */
                                                let ai_comments;
                                                let standby_context = `Standby, AI is now responsing your request..`;
                                                handle_ai_comments(reply_comment_id, (attempts, max)=> {
                                                    if (!ai_comments) return;
                                                    // direct updates, no need for words_typer.
                                                    ai_comments.querySelector(".vcontent p").textContent = standby_context + `（${max - attempts}）`;
                                                }, (data)=> {
                                                    const replied_id = data?.reply_id;
                                                    let comment_preview = that.vlist.querySelector('.comment_preview');
                                                    if (comment_preview) comment_preview.classList.remove('comment_preview');
                                                    // update current to normal-replyto
                                                    if (reply_link && comment_nick) {
                                                        reply_link.dataset.replyto = comment_nick.textContent;
                                                        reply_link.setAttribute('aria-label', `正在回复给：@${comment_nick.textContent}`);
                                                    }
                                                    // comment @2ber ai filter
                                                    if (reply_comment_id === comment_pid && that.vlist.querySelector(`.vcard#comment-${replied_id}`)) { //null === filter_c_val.toLowerCase().match('2ber')
                                                        console.warn('canceled ai-reply.');
                                                        return;
                                                    }
                                                    if (data.status === 'none') {
                                                        if (ai_comments) ai_comments.querySelector(".vcontent p").textContent = JSON.stringify(data);
                                                        return;
                                                    } else if (data.status === 'error') {
                                                        if (ai_comments) ai_comments.querySelector(".vcontent p").textContent = data.reason;
                                                        return;
                                                    }
                                                    if (!ai_comments) {
                                                        const comment_clone = temp_comment.cloneNode(true);
                                                        comment_clone.id = 'comment-' + reply_comment_id;
                                                        comment_clone.classList = 'vcard magnetics ai';
                                                        comment_clone.querySelector('.vhead .vadmin')?.remove();
                                                        comment_clone.querySelector('img').src = 'https://imgs.2broear.com/2024/01/favicon.ico';
                                                        comment_clone.querySelector('.vhead .useragent').outerHTML = `<span class="vsys vai">AI Comment #${reply_comment_id}</span>`;
                                                        // update 2ber(ai) info
                                                        comment_nick = comment_clone.querySelector('.vnick em');
                                                        comment_clone.querySelector('.vcontent').innerHTML = `<a href="#comment-${reply_comment_id}">@${comment_nick.textContent}</a>，<p></p>`;
                                                        comment_nick.textContent = '2BER';  // update 2BER nick
                                                        <?php echo $words_typer ? 'words_typer(comment_clone.querySelector(".vcontent p"), standby_context, 35, "' . $shuffle_typer . '");' : 'comment_clone.querySelector(".vcontent p").textContent = standby_context;'; ?>;
                                                        // remove current reply info on processing..
                                                        if (reply_link) comment_clone.querySelector('.comment-reply-link').remove();
                                                        // update new comment_sibings node.
                                                        const comment_sibings = comment_preview.nextElementSibling;
                                                        const comment_parents = comment_preview.parentNode;
                                                        const is_childs_reply = comment_parents.classList.contains('children');
                                                        // comment_preview.classList.remove('comment_preview');
                                                        if (is_childs_reply) {
                                                            ai_comments = comment_clone;
                                                        } else {
                                                            ai_comments = document.createElement('UL');
                                                            ai_comments.className = 'children';
                                                            ai_comments.dataset.cpid = comment_pid;
                                                            ai_comments.appendChild(comment_clone);
                                                        }
                                                        if (comment_sibings) {
                                                            that.vlist.insertBefore(ai_comments, comment_sibings);
                                                        } else {
                                                            comment_parents.appendChild(ai_comments);
                                                        }
                                                    }
                                                    if (data.status === 'completed') {
                                                        standby_context = data.reply_content;
                                                        <?php echo $words_typer ? 'words_typer(ai_comments.querySelector(".vcontent p"), standby_context, 25, "' . $shuffle_typer . '");' : 'ai_comments.querySelector(".vcontent p").textContent = standby_context;'; ?>;
                                                        ai_comments.id = 'comment-' + replied_id;
                                                        if (ai_comments.classList.contains('children')) ai_comments.parentNode.dataset.cpid = comment_pid;
                                                        // updaet final-reply info
                                                        comment_nick = ai_comments.querySelector('.vnick em');
                                                        if (reply_link) ai_comments.querySelector('.vmeta').innerHTML += `<a rel="nofollow" class="vat noslide comment-reply-link" title="追问AI无需@" href="javascript:void(0);" data-commentid="${replied_id}" data-postid="${comment_cid}" data-belowelement="comment-${replied_id}" data-respondelement="respond" data-replyto="2BER" aria-label="正在回复给：@2BER">回复</a>`;
                                                    }
                                                }, (replied_id)=> {
                                                    ai_comments.querySelector('.vmeta').innerHTML += `<a rel="nofollow" class="vat noslide comment-retry-link" href="javascript:void(0);" data-commentid="${replied_id}" data-postid="${comment_cid}" data-belowelement="comment-${replied_id}" data-respondelement="respond" data-replyto="2BER" aria-label="重试回复给：@2BER" data-nonce="<?php echo wp_create_nonce( 'wp_rest' ); ?>">${that.reply_obj.context.retry}</a>`;
                                                    standby_context = "Sorry, 2BER AI might busy now.. (服务器繁忙，点击右侧按钮可重试)";
                                                    <?php echo $words_typer ? 'words_typer(ai_comments.querySelector(".vcontent p"), standby_context, 25, "' . $shuffle_typer . '");' : 'ai_comments.querySelector(".vcontent p").textContent = standby_context;'; ?>;
                                                });
                                            <?php
                                                }
                                            ?>
                                            }
                                            try {
                                                res = JSON.parse(res);
                                                if (res?.success) {
                                                    handleComment();
                                                } else if (res?.message) {
                                                    alert(res.message);
                                                    t.textContent = t.value = "<?php echo $text_submit; ?>";
                                                    that.dom.classList.remove(that.reply_obj.context.class_no_reply);  //enable reply
                                                }
                                            } catch (e) {
                                                console.debug(e);
                                                handleComment();
                                            }
                                            ai_mcoments = temp_comment = container = null;  //free memory
                                            t.textContent = t.value = "<?php echo $text_submit; ?>";
                                            comment.value = "";
                                            that.dom.classList.remove(that.reply_obj.context.class_no_reply);  //enable reply
                                            // return reply
                                            that.cancelReply();
                                            // restore cf-verification(no mater success)
                                            <?php if ($cf_turnstile_wordpress) echo 'that.resetTurnstile();'; ?>
                                        }, function(err) {
                                            switch (err) {
                                                case 403:
                                                    err = that.reply_obj.context.comment_block;
                                                    break;
                                                case 409:
                                                    err = that.reply_obj.context.comment_repeat;
                                                    break;
                                                case 422:
                                                    err = that.reply_obj.context.comment_repeats;
                                                    break;
                                                case 429:
                                                    err = that.reply_obj.context.comment_limit;
                                                    break;
                                                case 418:
                                                    err = that.reply_obj.context.comment_limits;
                                                    break;
                                                case 500:
                                                    err = that.reply_obj.context.comment_error;
                                                    break;
                                                default:
                                                    // err = err;
                                            }
                                            alert(err);
                                            comment.focus();
                                            t.textContent = t.value = "<?php echo $text_submit; ?>";
                                            that.dom.classList.remove(that.reply_obj.context.class_no_reply);  //enable reply
                                            // return reply
                                            that.cancelReply();
                                            // restore cf-verification(no mater success)
                                            <?php if ($cf_turnstile_wordpress) echo 'that.resetTurnstile();'; ?>
                                        }
                                    );
                                }, c_val);
                            })(t);
                        }
                <?php
                    } else {
                ?>
                        /**
                         * comment submit handler
                         * without ajax
                         **/
                        if (t.classList.contains('submit_btn')) {
                            e.preventDefault();  // prevent form submit..
                            // comment filter
                            that.filterComments((filter_comment, filter_exit)=> {
                                if (filter_exit) {
                                    alert(filter_comment);
                                    return;
                                }
                                that.vtext.value = filter_comment;  // update filtered comment
                                // exec submit manually
                                that.vwrap.querySelector('form').submit();
                            });
                        }
                <?php
                    }
                ?>
                    }, 'onclick');
                },
                writable: false,
                configurable: false,
                enumerable: false,
            });
            
            Object.defineProperty(vcomments.init.prototype, 'verify', {
                get() {
                    return this.dom.querySelector('#widget-container input[name=cf-turnstile-response]');
                },
                set(dom) {
                    this.dom = dom;
                }
            });
            
            const comments_init = new vcomments.init(vcomments.dom.box);
            // register events
            comments_init.dispatchEvents();
            // init canvas
            comments_init.initCanvas();
            console.log(comments_init);
        </script>
    <?php
        }
    ?>
    </div>
<?php
    }
?>