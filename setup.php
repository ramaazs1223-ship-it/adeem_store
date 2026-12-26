<?php
// Adeem setup - version 3
set_time_limit(0);
ini_set('memory_limit','512M');
ini_set('display_errors','1');
$errors=[];
add_filter('wp_fatal_error_handler_enabled','__return_false');
add_filter('wp_die_handler',function(){ return function($m){ echo "\nADEEM ERROR (wp_die): ".(is_wp_error($m)?$m->get_error_message():wp_strip_all_tags((string)$m))."\n"; exit(1); }; });
$whatsapp='962781244476';
$email='ramaazs@gmail.com';
$wa='https://wa.me/'.$whatsapp.'?text='.rawurlencode('مرحباً أديم، عندي سؤال');
wp_set_current_user(1);
require_once ABSPATH.'wp-admin/includes/image.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/plugin.php';
require_once ABSPATH.'wp-admin/includes/theme.php';
$dir='/wordpress/adeem/';
$data=json_decode(file_get_contents($dir.'data.json'),true);

/* 1. General settings */
try {
$opts=['blogname'=>'أديم','admin_email'=>$email,'woocommerce_email_from_address'=>$email,'blogdescription'=>'على الأديم، يبقى الأثر','timezone_string'=>'Asia/Amman',
'woocommerce_default_country'=>'JO','woocommerce_currency'=>'JOD','woocommerce_price_num_decimals'=>2,
'woocommerce_coming_soon'=>'no','woocommerce_enable_reviews'=>'yes','woocommerce_enable_review_rating'=>'yes',
'woocommerce_manage_stock'=>'yes','woocommerce_enable_guest_checkout'=>'yes','elementor_experiment-container'=>'active',
'elementor_disable_color_schemes'=>'yes','elementor_disable_typography_schemes'=>'yes','elementor_onboarded'=>true];
foreach($opts as $k=>$v) update_option($k,$v);
update_option('woocommerce_onboarding_profile',['skipped'=>true]);
global $wp_rewrite; $wp_rewrite->set_permalink_structure('/%postname%/');
} catch(\Throwable $e) { $errors[]='Section 1: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 2. Shipping and payments */
try {
foreach([['عمّان','JO:AM','state',2],['باقي الأردن','JO','country',4]] as $z){
  $zone=new WC_Shipping_Zone(); $zone->set_zone_name($z[0]); $zone->add_location($z[1],$z[2]); $zone->save();
  $iid=$zone->add_shipping_method('flat_rate');
  update_option('woocommerce_flat_rate_'.$iid.'_settings',['title'=>'توصيل','tax_status'=>'none','cost'=>(string)$z[3]]);
}
update_option('woocommerce_cod_settings',['enabled'=>'yes','title'=>'الدفع عند الاستلام','description'=>'ادفع نقداً عند استلام طلبك.','instructions'=>'رسالتك في الطريق إليك.']);
update_option('woocommerce_bacs_settings',['enabled'=>'yes','title'=>'حوالة بنكية','description'=>'حوّل المبلغ إلى حساب المتجر (تجريبي).']);
} catch(\Throwable $e) { $errors[]='Section 2: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 3. Users */
try {
function adeem_user($login,$role,$name){
  $id=username_exists($login);
  if(!$id) $id=wp_insert_user(['user_login'=>$login,'user_pass'=>'Adeem@2026','user_email'=>$login.'@example.com','display_name'=>$name,'role'=>$role]);
  return $id;
}
adeem_user('manager','shop_manager','مدير المتجر');
$customer=adeem_user('customer','customer','زبون تجريبي');
} catch(\Throwable $e) { $errors[]='Section 3: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 4. Images */
try {
function adeem_img($name){
  static $cache=[]; global $dir;
  if(isset($cache[$name])) return $cache[$name];
  $ext=$name==='logo'?'png':'jpg';
  $up=wp_upload_dir(); $file=$up['path'].'/adeem-'.$name.'.'.$ext;
  copy($dir.$name.'.'.$ext,$file);
  $id=wp_insert_attachment(['post_mime_type'=>$ext==='png'?'image/png':'image/jpeg','post_title'=>'أديم '.$name,'post_status'=>'inherit'],$file);
  wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$file));
  update_post_meta($id,'_wp_attachment_image_alt','أديم '.$name);
  return $cache[$name]=$id;
}

$lines=[1=>'لكلامٍ يستحق أن يبقى.',2=>'خفيفة على اليد، ثقيلة بالمعنى.',3=>'يلتقط الضوء قبل أن يلتقط الحبر.',4=>'تحفظ الليل في زجاجة.',5=>'ليجفّ الحبر، ولا يجفّ الشعور.',
6=>'بياضٌ ينتظر اعترافك الأول.',7=>'تخبّئ ما لا يُقال بصوت.',8=>'مدنٌ بعيدة تصلك بورقة.',9=>'لأسماءٍ لا تريد أن تضيعها.',10=>'يتذكّر أين توقفت.',
11=>'وردة لا تذبل على رسالتك.',12=>'دفءٌ صغير قبل الوداع.',14=>'لفتح رسالة طال انتظارها.',15=>'بيتٌ صغير لأقلامك.',16=>'كل ما تحتاجه رسالة واحدة.',17=>'لتختم ما كتبه قلبك.',18=>'بداية هادئة لمن يتعلّم الخط.',19=>'لمن يعيش بين الصفحات.',
20=>'يحمل أيامك ولا يحكيها لأحد.',21=>'لون حكايتك القادمة.',22=>'القطرة التي تغلق السر.',23=>'رفيقة الطريق لأقلامك.',24=>'حرفٌ واحد، وتعرف من المرسل.',25=>'عقدة أخيرة قبل أن تُهدى.',
26=>'ضوءٌ أخضر لسهرات الكتابة.',27=>'للوقت الذي لا يعود.',28=>'لترى ما فاتك بين السطور.',29=>'لرسائل لم تأتِ لحظة ردّها.',30=>'زهرة أوقفنا عندها الزمن.',31=>'مكانٌ آمن لما لا تقدر على رميه.',
34=>'مكتبٌ يشبه من يجلس إليه.',35=>'اجمع ما بقي، واحفظه.',36=>'لأماكن تمنّيت أن تزورها.',39=>'تنتظر فيه الرسائل دورها.',40=>'سافر كثيراً، ويعرف كيف يحفظ السر.',41=>'صوت قديم من أيام الدراسة.',42=>'لكل رسالة وزنها.',43=>'يعدّ الأيام بهدوء.'];
} catch(\Throwable $e) { $errors[]='Section 4: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 5. Products */
try {
function adeem_cat($name){
  $t=term_exists($name,'product_cat');
  if(!$t) $t=wp_insert_term($name,'product_cat');
  return (int)$t['term_id'];
}
function adeem_base($p,$d){
  $p->set_name($d['name']); $p->set_status('publish'); $p->set_sku('AD-'.$d['id']);
  global $lines;
  $p->set_description($d['desc']); $p->set_short_description('<p><em>'.$lines[$d['id']].'</em></p><p>'.$d['desc'].'</p>');
  $p->set_purchase_note('شكراً لأنك اخترت أن تكتب. نلفّ طلبك كأنه رسالة.');
  $p->set_category_ids([adeem_cat($d['cat'])]);
  $p->set_featured(in_array($d['id'],[1,16,20,26]));
  $p->set_reviews_allowed(true);
}
function adeem_images($p,$names){
  $ids=array_map('adeem_img',$names);
  $p->set_image_id(array_shift($ids)); $p->set_gallery_image_ids($ids);
}
$map=[];
foreach($data['simple'] as $d){
  $p=new WC_Product_Simple(); adeem_base($p,$d); adeem_images($p,$d['images']);
  $p->set_regular_price((string)$d['price']); if($d['id']==1) $p->set_sale_price('14');
  $p->set_manage_stock(true); $p->set_stock_quantity($d['stock']);
  $map[$d['id']]=$p->save();
}
foreach($data['grouped'] as $d){
  $p=new WC_Product_Grouped(); adeem_base($p,$d); adeem_images($p,$d['images']);
  $p->set_children(array_map(function($i) use($map){return $map[$i];},$d['children']));
  $map[$d['id']]=$p->save();
}
foreach($data['variable'] as $d){
  $p=new WC_Product_Variable(); adeem_base($p,$d);
  adeem_images($p,array_column($d['vars'],'image'));
  $a=new WC_Product_Attribute(); $a->set_name($d['attr']); $a->set_options(array_column($d['vars'],'value'));
  $a->set_visible(true); $a->set_variation(true);
  $p->set_attributes([$a]); $pid=$p->save();
  foreach($d['vars'] as $v){
    $x=new WC_Product_Variation(); $x->set_parent_id($pid);
    $x->set_attributes([sanitize_title($d['attr'])=>$v['value']]);
    $x->set_regular_price((string)$v['price']); $x->set_manage_stock(true); $x->set_stock_quantity($v['stock']);
    $x->set_image_id(adeem_img($v['image'])); $x->save();
  }
  WC_Product_Variable::sync($pid);
  $map[$d['id']]=$pid;
}
} catch(\Throwable $e) { $errors[]='Section 5: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 6. SEO */
try {
foreach([1=>'قلم حبر نحاسي',20=>'دفتر جلدي',26=>'مصباح مكتب أخضر'] as $i=>$kw){
  update_post_meta($map[$i],'_yoast_wpseo_focuskw',$kw);
  update_post_meta($map[$i],'_yoast_wpseo_metadesc',$kw.' من متجر أديم، بطابع عتيق وصناعة أنيقة. اطلبه الآن مع التوصيل داخل الأردن.');
}
} catch(\Throwable $e) { $errors[]='Section 6: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 7. Sample review */
try {
$c=wp_insert_comment(['comment_post_ID'=>$map[1],'comment_author'=>'زبون تجريبي','comment_author_email'=>'customer@example.com',
'user_id'=>$customer,'comment_content'=>'تقييم تجريبي: قلم أنيق والكتابة فيه ناعمة.','comment_type'=>'review','comment_approved'=>1]);
update_comment_meta($c,'rating',5);
wc_delete_product_transients($map[1]);
} catch(\Throwable $e) { $errors[]='Section 7: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 8. WooCommerce pages */
try {
WC_Install::create_pages();
wp_update_post(['ID'=>wc_get_page_id('shop'),'post_title'=>'المتجر']);
wp_update_post(['ID'=>wc_get_page_id('cart'),'post_title'=>'السلة','post_content'=>'[woocommerce_cart]']);
wp_update_post(['ID'=>wc_get_page_id('checkout'),'post_title'=>'إتمام الطلب','post_content'=>'[woocommerce_checkout]']);
wp_update_post(['ID'=>wc_get_page_id('myaccount'),'post_title'=>'حسابي']);
} catch(\Throwable $e) { $errors[]='Section 8: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 9. Wishlist */
try {
function adeem_page($title,$slug,$content=''){
  return wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>$content]);
}
$wish=adeem_page('المفضلة','wishlist','[ti_wishlistsview]');
update_option('tinvwl-page',array_merge((array)get_option('tinvwl-page',[]),['wishlist'=>$wish]));
update_option('tinvwl-add_to_wishlist',array_merge((array)get_option('tinvwl-add_to_wishlist',[]),['position'=>'after','text'=>'أضف للمفضلة']));
} catch(\Throwable $e) { $errors[]='Section 9: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 10. Elementor helpers */
try {
function adeem_eid(){ return substr(md5(uniqid('',true)),0,7); }
function adeem_box($children,$settings=[],$inner=false){ return ['id'=>adeem_eid(),'elType'=>'container','isInner'=>$inner,'settings'=>$settings,'elements'=>$children]; }
function adeem_w($type,$settings){ return ['id'=>adeem_eid(),'elType'=>'widget','widgetType'=>$type,'settings'=>$settings,'elements'=>[]]; }
function adeem_pad($t,$s){ return ['unit'=>'px','top'=>"$t",'bottom'=>"$t",'left'=>"$s",'right'=>"$s",'isLinked'=>false]; }
function adeem_head($t,$color='#6B4226',$tag='h2'){ return adeem_w('heading',['title'=>$t,'align'=>'center','title_color'=>$color,'header_size'=>$tag]); }
function adeem_para($t,$color='#3E2C23'){ return adeem_w('text-editor',['editor'=>'<p style="text-align:center">'.$t.'</p>','text_color'=>$color]); }
function adeem_btn($t,$url){ return adeem_w('button',['text'=>$t,'link'=>['url'=>$url],'align'=>'center','background_color'=>'#7B2D26','button_text_color'=>'#F3E9D2']); }
function adeem_pic($name,$url=''){ $id=adeem_img($name); $s=['image'=>['id'=>$id,'url'=>wp_get_attachment_url($id)]];
  if($url){ $s['link_to']='custom'; $s['link']=['url'=>$url]; } return adeem_w('image',$s); }
function adeem_section($children,$bg='#F3E9D2'){ $bg=$bg==='#FBF5E8'?'rgba(255,250,238,0.7)':'rgba(243,233,210,0)'; return adeem_box($children,['background_background'=>'classic','background_color'=>$bg,'padding'=>adeem_pad(60,20)]); }
function adeem_row($cols,$width){ $out=[]; foreach($cols as $c) $out[]=adeem_box($c,['content_width'=>'full','width'=>['unit'=>'%','size'=>$width],'width_mobile'=>['unit'=>'%','size'=>100]],true);
  return adeem_box($out,['content_width'=>'full','flex_direction'=>'row','flex_wrap'=>'wrap','flex_justify_content'=>'center'],true); }
function adeem_elementor_save($id,$els){
  update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode($els)));
  update_post_meta($id,'_elementor_edit_mode','builder');
  update_post_meta($id,'_elementor_template_type','wp-page');
  update_post_meta($id,'_elementor_version',ELEMENTOR_VERSION);
  update_post_meta($id,'_wp_page_template','elementor_header_footer');
  update_post_meta($id,'site-post-title','disabled');
}
} catch(\Throwable $e) { $errors[]='Section 10: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 11. Home, About, Contact */
try {
$shop=get_permalink(wc_get_page_id('shop'));
$hero=adeem_img('hero');
$home=adeem_page('الرئيسية','home');
$cats=[]; foreach([['أدوات الكتابة','p1'],['الورق والمراسلة','p7'],['الأختام والإكسسوارات','p11'],['ديكور المكتب العتيق','p26']] as $c){
  $url=get_term_link(adeem_cat($c[0]),'product_cat');
  $cats[]=[adeem_pic($c[1],$url),adeem_btn($c[0],$url)];
}
adeem_elementor_save($home,[
  adeem_box([adeem_head('أديم','#F3E9D2','h1'),adeem_para('على الأديم، يبقى الأثر','#F3E9D2'),adeem_btn('تسوّق الآن',$shop)],
    ['min_height'=>['unit'=>'vh','size'=>75],'flex_justify_content'=>'center','background_background'=>'classic',
     'background_image'=>['id'=>$hero,'url'=>wp_get_attachment_url($hero)],'background_position'=>'center center','background_size'=>'cover',
     'background_overlay_background'=>'classic','background_overlay_color'=>'#2A1A10','background_overlay_opacity'=>['unit'=>'px','size'=>0.55]]),
  adeem_section([adeem_head('من أين تبدأ رسالتك؟'),adeem_row($cats,23)]),
  adeem_section([adeem_head('مختارات أديم'),adeem_para('قطعٌ اخترناها لمن ما زال يكتب بيده.'),adeem_w('shortcode',['shortcode'=>'[featured_products limit="4" columns="4"]'])],'#FBF5E8'),
  adeem_section([adeem_head('حكايتنا'),adeem_row([[adeem_pic('p20a')],[adeem_para('قبل الورق، كتب العرب على الأديم، جلدٍ بلون الأرض. ومتجرنا يرجّع للكتابة ملمسها.'),adeem_btn('اقرأ أكثر',home_url('/about/'))]],45)]),
  adeem_section([adeem_row([
    [adeem_w('eael-info-box',['eael_infobox_img_type'=>'icon','eael_infobox_title'=>'تغليف عتيق','eael_infobox_text'=>'كل طلب بورق وشريط وختم شمع.'])],
    [adeem_w('eael-info-box',['eael_infobox_img_type'=>'icon','eael_infobox_title'=>'توصيل للأردن','eael_infobox_text'=>'إلى عمّان وباقي المحافظات.'])],
    [adeem_w('eael-info-box',['eael_infobox_img_type'=>'icon','eael_infobox_title'=>'الدفع عند الاستلام','eael_infobox_text'=>'أو بحوالة بنكية.'])]],31)],'#FBF5E8'),
  adeem_section([adeem_w('eael-cta-box',['eael_cta_title'=>'أطقم الهدايا','eael_cta_content'=>'<p>رسالة كاملة بعلبة واحدة.</p>','eael_cta_btn_text'=>'اكتشف الأطقم',
    'eael_cta_btn_link'=>['url'=>get_permalink($map[16])]])]),
]);
$about=adeem_page('من نحن','about');
adeem_elementor_save($about,[adeem_section([adeem_head('حكاية أديم','#6B4226','h1'),adeem_pic('p35'),
  adeem_para('الأديم هو الجلد المدبوغ ووجه الأرض، وعليه كتب العرب قبل الورق. أديم متجر لأدوات الكتابة والمراسلة العتيقة، لمن يحب أن يبقى لكلامه أثر.'),adeem_btn('تسوّق الآن',$shop)])]);
$fields=[['name','name-1','اسمك',true],['email','email-1','بريدك الإلكتروني',true],['textarea','textarea-1','اكتب لنا ما تشاء',true]];
$wrappers=[]; foreach($fields as $k=>$f) $wrappers[]=['wrapper_id'=>'wrapper-'.($k+1),'fields'=>[['element_id'=>$f[1],'type'=>$f[0],'cols'=>12,'field_label'=>$f[2],'required'=>$f[3]]]];
$fid=0; try { $fid=Forminator_API::add_form('رسالة إلى أديم',$wrappers,['formName'=>'رسالة إلى أديم','submitData'=>['custom-submit-text'=>'أرسل الرسالة'],'thankyou-message'=>'وصلت رسالتك. سنرد عليك قريباً.']);
} catch(\Throwable $e) { $errors[]='Form: '.$e->getMessage(); }
$form=(!$fid||is_wp_error($fid))?'':'[forminator_form id="'.$fid.'"]';
$contact=adeem_page('تواصل معنا','contact');
adeem_elementor_save($contact,[adeem_section([adeem_head('اكتب لنا رسالة','#6B4226','h1'),adeem_para('عمّان، الأردن · '.$email.' · 0781244476'),adeem_w('shortcode',['shortcode'=>$form]),adeem_btn('راسلنا على واتساب',$wa)])]);
update_option('show_on_front','page'); update_option('page_on_front',$home);

$policy=[
'privacy'=>['سياسة الخصوصية','نجمع اسمك وعنوانك ورقم هاتفك وبريدك فقط لتجهيز طلبك وتوصيله. لا نبيع بياناتك ولا نشاركها إلا مع جهة التوصيل. تستطيع طلب تعديلها أو حذفها في أي وقت بمراسلتنا على ramaazs@gmail.com.'],
'returns'=>['سياسة الإرجاع والاستبدال','يمكنك طلب الاستبدال أو الإرجاع خلال 7 أيام من الاستلام، بشرط أن تكون القطعة غير مستعملة وبتغليفها. الحبر والشمع المفتوح لا يُرجع. القطعة التالفة نبدّلها على حسابنا.'],
'shipping'=>['سياسة الشحن والتوصيل','داخل عمّان: 2 دينار، خلال يوم إلى يومين. باقي الأردن: 4 دنانير، خلال 2 إلى 4 أيام. الدفع عند الاستلام أو بحوالة بنكية.'],
'terms'=>['الشروط والأحكام','الأسعار بالدينار الأردني. يُؤكد الطلب حسب توفر المخزون. صور المنتجات توضيحية وقد يختلف اللون قليلاً. هذا متجر تجريبي لمشروع دراسي.']];
$pol=[]; foreach($policy as $slug=>$x){
  $pol[$slug]=adeem_page($x[0],$slug);
  adeem_elementor_save($pol[$slug],[adeem_section([adeem_head($x[0],'#6B4226','h1'),adeem_para($x[1])])]);
}
update_option('wp_page_for_privacy_policy',$pol['privacy']);
update_option('woocommerce_terms_page_id',$pol['terms']);
$links=[]; foreach($pol as $slug=>$id) $links[]='<a style="color:#F3E9D2" href="'.get_permalink($id).'">'.$policy[$slug][0].'</a>';
} catch(\Throwable $e) { $errors[]='Section 11: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 12. Menu, header, footer */
try {
$menu=wp_create_nav_menu('adeem-menu');
foreach(array_filter([$home??0,wc_get_page_id('shop'),$about??0,$contact??0,wc_get_page_id('cart'),$wish??0,wc_get_page_id('myaccount')]) as $pid){
  wp_update_nav_menu_item($menu,0,['menu-item-object-id'=>$pid,'menu-item-object'=>'page','menu-item-type'=>'post_type','menu-item-status'=>'publish']);
}
set_theme_mod('nav_menu_locations',['primary'=>$menu,'mobile_menu'=>$menu]);
function adeem_hfe($title,$type,$els){
  $id=wp_insert_post(['post_type'=>'elementor-hf','post_status'=>'publish','post_title'=>$title]);
  adeem_elementor_save($id,$els);
  update_post_meta($id,'_wp_page_template','elementor_canvas');
  update_post_meta($id,'ehf_template_type',$type);
  update_post_meta($id,'ehf_target_include_locations',['rule'=>['basic-global'],'specific'=>[]]);
}
adeem_hfe('Header','type_header',[adeem_box([
  adeem_box([adeem_pic('logo',home_url('/'))],['content_width'=>'full','width'=>['unit'=>'px','size'=>150]],true),
  adeem_box([adeem_w('navigation-menu',['menu'=>'adeem-menu','layout'=>'horizontal','dropdown'=>'tablet','color_menu_item'=>'#6B4226'])],['content_width'=>'full','width'=>['unit'=>'%','size'=>75],'width_mobile'=>['unit'=>'%','size'=>40]],true)
],['flex_direction'=>'row','flex_align_items'=>'center','flex_justify_content'=>'space-between','background_background'=>'classic','background_color'=>'#F3E9D2','padding'=>adeem_pad(8,20)])]);
adeem_hfe('Footer','type_footer',[adeem_box([adeem_head('أديم','#F3E9D2','h3'),adeem_para('على الأديم، يبقى الأثر · © 2026','#F3E9D2'),adeem_para(implode(' · ',$links),'#F3E9D2'),
  adeem_w('button',['text'=>'واتساب','link'=>['url'=>$wa,'is_external'=>'on'],'background_color'=>'#2F6B4F','button_text_color'=>'#FFFFFF','_css_classes'=>'adeem-wa'])],['background_background'=>'classic','background_color'=>'#6B4226','padding'=>adeem_pad(30,20)])]);
set_theme_mod('custom_logo',adeem_img('logo'));
} catch(\Throwable $e) { $errors[]='Section 12: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 13. Same colours and fonts on every page */
try {
wp_update_custom_css_post('@import url("https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@400;700&display=swap");
body,.ast-separate-container,.site-content{background-color:#F3E9D2!important;color:#3E2C23;font-family:Tajawal,sans-serif}
h1,h2,h3,.elementor-heading-title,.woocommerce-loop-product__title,.product_title{font-family:Amiri,serif!important;color:#6B4226}
a{color:#7B2D26}
.button,button,input[type=submit],.added_to_cart,.wc-block-components-button{background-color:#7B2D26!important;color:#F3E9D2!important;border-radius:2px!important}
.ast-article-single,.ast-article-post,.ast-woocommerce-container{background:#FBF5E8!important}
ul.products li.product img{border:1px solid #B08D57;padding:4px;background:#fff}
.price,.price ins{color:#7B2D26!important}
span.onsale{background:#B08D57!important}
.adeem-wa{position:fixed!important;bottom:18px;left:18px;width:auto!important;z-index:999}
.adeem-wa .elementor-button{border-radius:40px!important;background-color:#2F6B4F!important}
ul.products li.product{transition:transform .4s}
ul.products li.product:hover{transform:translateY(-5px)}
body,.ast-separate-container{background-image:url("data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22240%22 height=%22240%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%22.75%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3CfeColorMatrix values=%220 0 0 0 .42 0 0 0 0 .26 0 0 0 0 .15 0 0 0 .22 0%22/%3E%3C/filter%3E%3Crect width=%22240%22 height=%22240%22 filter=%22url(%23n)%22/%3E%3C/svg%3E"),radial-gradient(ellipse at center,rgba(255,250,235,.9) 0%,rgba(214,190,150,.55) 100%)!important;background-attachment:fixed!important}
.site-content{background:transparent!important}
.ast-article-single,.ast-article-post,.ast-woocommerce-container{background:rgba(251,245,232,.75)!important;border:1px solid rgba(176,141,87,.45);box-shadow:0 8px 30px rgba(74,44,24,.12)}
.ehf-header #masthead{border-bottom:4px double #B08D57;box-shadow:0 4px 18px rgba(74,44,24,.15)}
h2.elementor-heading-title::after{content:"❦";display:block;color:#B08D57;font-size:22px;margin-top:6px}
ul.products li.product{background:#FBF5E8;padding:10px!important;border:1px solid #D8C3A0;box-shadow:0 6px 18px rgba(74,44,24,.14);text-align:center}
.elementor-widget-image img{border:6px solid #FBF5E8;box-shadow:0 8px 22px rgba(74,44,24,.22)}
.elementor-location-header img,#masthead .elementor-widget-image img{border:0;box-shadow:none}
.post-type-archive-product .ast-woocommerce-container::before{content:"كل قطعةٍ هنا جزءٌ من رسالة";display:block;text-align:center;font-family:Amiri,serif;font-size:30px;color:#6B4226;padding:18px 0;border-bottom:4px double #B08D57;margin-bottom:24px}');
} catch(\Throwable $e) { $errors[]='Section 13: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 14. Test order */
try {
$o=wc_create_order(['customer_id'=>$customer]);
$o->add_product(wc_get_product($map[1]),1); $o->add_product(wc_get_product($map[6]),2);
$addr=['first_name'=>'زبون','last_name'=>'تجريبي','address_1'=>'شارع الجامعة','city'=>'عمّان','state'=>'JO:AM','country'=>'JO','email'=>'customer@example.com','phone'=>'0790000000'];
$o->set_address($addr,'billing'); $o->set_address($addr,'shipping');
$o->set_payment_method('cod'); $o->set_payment_method_title('الدفع عند الاستلام');
$o->calculate_totals(); $o->update_status('processing');
} catch(\Throwable $e) { $errors[]='Section 14: '.$e->getMessage().' (line '.$e->getLine().')'; }

/* 15. Clean up */
try {
foreach(['hello-world'=>'post','sample-page'=>'page','privacy-policy'=>'page','refund_returns'=>'page'] as $slug=>$type){
  $x=get_posts(['name'=>$slug,'post_type'=>$type,'post_status'=>'any','numberposts'=>1]);
  if($x) wp_delete_post($x[0]->ID,true);
}
delete_plugins(array_values(array_filter(['akismet/akismet.php','hello.php'],function($f){return file_exists(WP_PLUGIN_DIR.'/'.$f);})));
foreach(wp_get_themes() as $slug=>$t) if($slug!=='astra') delete_theme($slug);
foreach(['_wc_activation_redirect','elementor_activation_redirect'] as $t) delete_transient($t);
if(class_exists('\Elementor\Plugin')) \Elementor\Plugin::$instance->files_manager->clear_cache();
flush_rewrite_rules();
} catch(\Throwable $e) { $errors[]='Section 15: '.$e->getMessage().' (line '.$e->getLine().')'; }

if($errors){ echo "ADEEM ERRORS:\n".implode("\n",$errors)."\n"; exit(1); }
