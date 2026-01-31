<?php


require ("../system/sql.php");
date_default_timezone_set("Asia/Tashkent");
$time = date('H:i');
$sana = date('d.m.Y');
ob_start();

define('API_KEY',"7500525333:AAG2xltlinmKLhJ1lNvCYHzBHVZIwx7ojic");
$bot=bot('getMe')->result->username;
$admin="5909866023";
$idbot="7500525333";

function enc($var,$exception) {
if($var=="encode"){
return base64_encode($exception);
}elseif($var=="decode"){
return base64_decode($exception);
}
}


function bot($method,$datas=[]){
    $url = "https://api.telegram.org/bot".API_KEY."/".$method;
    $ch = curl_init();
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
    $res = curl_exec($ch);
    if(curl_error($ch)){
        var_dump(curl_error($ch));
    }else{
        return json_decode($res);
    }
}

function rmdirPro($path){
    $scan = array_diff(scandir($path), ['.','..']);
    foreach($scan as $value){
        if(is_dir("{$path}/{$value}"))
            rmdirPro("{$path}/{$value}");
        else
            @unlink("{$path}/{$value}");
    }
    rmdir($path);
}



function trans($x){
$e = json_decode(file_get_contents("http://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=uz&dt=t&q=".urlencode($x).""),1);
return $e[0][0][0];
}



function getAdmin($chat){
global $idbot;
$stat = bot("getChatMember",[
"chat_id"=>$chat,
"user_id"=>$idbot,
])->result->status;
if($stat=="administrator"){
return true;
}
}



function number($a){
$form = number_format($a,0.00,' ',' ');
return $form;
}

function del(){
global $cid,$mid,$cid2,$mid2;
return bot('deleteMessage',[
'chat_id'=>$cid2.$cid,
'message_id'=>$mid2.$mid,
]);
}


function edit($id,$mid,$tx,$m=null){
return bot('editMessageText',[
'chat_id'=>$id,
'message_id'=>$mid,
'text'=>$tx,
'parse_mode'=>"HTML",
'reply_markup'=>$m,
]);
}



function sms($id,$tx,$m=null){
return bot('sendMessage',[
'chat_id'=>$id,
'text'=>$tx,
'parse_mode'=>"HTML",
'reply_markup'=>$m,
]);
}

function senph($id,$ph,$tx,$m=null){
return bot('sendPhoto',[
'chat_id'=>$id,
'photo'=>$ph,
'caption'=>$tx,
'parse_mode'=>"HTML",
'reply_markup'=>$m,
]);
}

function accl($d,$s,$j=false){
return bot('answerCallbackQuery',[
'callback_query_id'=>$d,
'text'=>$s,
'show_alert'=>$j
]);
}



function get($h){
return file_get_contents($h);
}

function put($h,$r){
file_put_contents($h,$r);
}

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$text = $message->text;
$cid = $message->chat->id;
$mid = $message->message_id;
$uid = $message->from->id;
$name = $message->from->first_name;

$botdel = $update->my_chat_member->new_chat_member;
$botdel_id = $update->my_chat_member->from->id;
$userstatus = $botdel->status;

$data = $update->callback_query->data;
$qid = $update->callback_query->id;
$cid2 = $update->callback_query->message->chat->id;
$mid2 = $update->callback_query->message->message_id;
$chat_id = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$name2 = $update->callback_query->from->first_name;
$uid2 = $update->callback_query->from->id;

if(isset($message)){
$result = mysqli_query($connect, "SELECT * FROM users WHERE id = $cid");
$row = mysqli_fetch_assoc($result);
if($row){
}else{
$key = md5(uniqid());
mysqli_query($connect,"INSERT INTO `users` (`id`, `referal`, `outing`, `status`, `balance`, `curator`, `api_key`, `step`) VALUES ('$cid', '0', '0', 'unban', '0', 'none', '$key', 'none')");
}
}


if(file_exists("set/$cid.txt")){
}else{
file_put_contents("set/$cid.txt","null");
}


$ref1 = get("user/$chat_id.txt");
$ref2 = get("user/$chat_id.id");
$result = mysqli_query($connect,"SELECT * FROM `users` WHERE id = $cid$chat_id");
$baza = file_get_contents("azo.dat");
$userInfo = mysqli_fetch_assoc($result);
$user_id = $userInfo['user_id'];
$balance = $userInfo['balance'];
$outing = $userInfo['outing'];
$step = $userInfo['step'];
$step = get("user/$cid.step");
$stepc = get("user/$cid2.step");
$resu = mysqli_query($connect,"SELECT * FROM `settings`");
$setting = mysqli_fetch_assoc($resu);
mkdir("user");
mkdir("set");
$post = file_get_contents("user/mid.txt");

$tili = json_encode([
'inline_keyboard'=>[
[['text'=>"🇺🇿 O'zbek tili",'callback_data'=>"lang_uz"],['text'=>"🇺🇿 Узбек тили",'callback_data'=>"lang_uzb"]],
[['text'=>"🇷🇺 Русский язык",'callback_data'=>"lang_ru"],['text'=>"🇺🇸 English",'callback_data'=>"lang_en"]],
[['text'=>"🇹🇯 Забони тоҷикй",'callback_data'=>"lang_tjk"],['text'=>"🇰🇬 Кыргыз тили",'callback_data'=>"lang_kgz"]],
[['text'=>"عربي 🇦🇪",'callback_data'=>"lang_arab"],['text'=>"🇹🇷 Türkçe",'callback_data'=>"lang_turk"]],
]
]);

if(isset($message)){
   $baza=file_get_contents("azo.dat");
   if(mb_stripos($baza,$chat_id) !==false){
   }else{
   $txt="\n$chat_id";
   $file=fopen("azo.dat","a");
   fwrite($file,$txt);
   fclose($file);
   }
}

if(isset($message)){
   $baza=file_get_contents("azo.dat");
   if(mb_stripos($baza,$cid) !==false){
   }else{
   $txt="\n$cid";
   $file=fopen("azo.dat","a");
   fwrite($file,$txt);
   fclose($file);
   }
}

$ort=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🔙 Orqaga"]],
]
]);

$aort=json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🗄️ Boshqaruv"]],
]
]);

$menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📦 Mablag' yig'ish"],['text'=>"🛒 Buyurtma berish"]],
[['text'=>"💳 Hisobim"],['text'=>"🎮 O'yinlar"]],
[['text'=>"📑 Yordam"]]
]
]);

if($cid == $admin or $cid2 == $admin){
$menu = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"📦 Mablag' yig'ish"],['text'=>"🛒 Buyurtma berish"]],
[['text'=>"💳 Hisobim"],['text'=>"🎮 O'yinlar"]],
[['text'=>"📑 Yordam"]],
[['text'=>"🗄️ Boshqaruv"]],
]
]);
}


$collectFunds = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🖇 Referal"],['text'=>"🔖 Topshiriqlar"]],
[['text'=>"📣 Obuna bo'lish"],['text'=>"🎁 Bonus"]],
[['text'=>"🎫 Promokod"],['text'=>"🔙 Orqaga"]]
]
]);

$game = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"🎟 LOTORIYA"],['text'=>"🎯 DARTS"]],
[['text'=>"🎲 DOMINO"],['text'=>"🏀 BASKETBOL"]],
[['text'=>"🎳 BOWLING"],['text'=>"⚽️ FUTBOL"]],[['text'=>"💣 Xavfli bomba"]],
[['text'=>"🔙 Orqaga"]]
]
]);

$panel = json_encode([
'resize_keyboard'=>true,
'keyboard'=>[
[['text'=>"⚙️ Buyurtma sozlamalari"]],
[['text'=>"📊 Statistika"],['text'=>"✉️ Xabar yuborish"]],
[['text'=>"👤 Foydalanuvchilar"],['text'=>"💬 Kanallar"]],
[['text'=>"🏦 To'lovlar"],['text'=>"Savollar ❓"]],
[['text'=>"🎟 Promokod"]],//[['text'=>"🎯 Oʻyinlar"]],
[['text'=>"🔙 Orqaga"]]
]
]);


if($text=="/starrt"){
sms($cid,"<b>👋 Assalomu Alaykum</b> <a href='tg://settings'>$name</a> !

<b>✉️ Bot kanal va guruhlarga faol obunachi yig'ib beradi.
Batafsil «📑 Yordam» menyusida</b>",$menu);
exit;
}

if($text == "/start") {
    $bonus_file = "bonuslar.txt";
    $user_id = $cid; 
    if (!file_exists($bonus_file)) {
        file_put_contents($bonus_file, "");
    }   
$bonus_users = file($bonus_file, FILE_IGNORE_NEW_LINES);
if (!in_array($user_id, $bonus_users)) {        
        mysqli_query($connect, "UPDATE users SET balance = balance + 2 WHERE id = '$user_id'");        
        file_put_contents($bonus_file, $user_id . PHP_EOL, FILE_APPEND);
$message = "<b>🎁 Tabriklaymiz! Sizga 2₱ bonus berildi!</b>\n\n";
    } else {
        $message = "";
    }
$message .= "<b>👋 Assalomu Alaykum</b> <a href='tg://settings'>$name</a>!\n\n";
    $message .= "<b>✉️ Bot kanal va guruhlarga faol obunachi yig'ib beradi.\n";
    $message .= "Batafsil «📑 Yordam» menyusida.</b>";
sms($cid, $message, $menu);
    exit;
}


$bla = get("azo.dat");
if(mb_stripos($text,"client_")!==false){
$refid = str_replace("/start client_","",$text);
if(strlen($refid)>0 and $refid>0){
if($refid == $cid){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"🚫 <b>Siz o‘zingizga referal bo‘lishingiz mumkin emas</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
exit();
}else{
if(mb_stripos($baza,"$cid")!==false){
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"❌ <b>Siz bizning botimizda allaqachon mavjudsiz.</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
exit();
}else{
file_put_contents("user/$cid.id",$refid);
file_put_contents("user/$cid.txt",$refid);
$referrer = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM users WHERE id = $refid"));
$new_balance = $referrer['balance'] + 2;
mysqli_query($connect, "UPDATE users SET balance = $new_balance WHERE id = $refid");
bot('sendMessage',[
'chat_id'=>$cid,
    'text'=>"🖥 <b>Asosiy menyudasiz.</b>",
    'parse_mode'=>'html',
'disable_web_page_preview'=>true,
'reply_markup'=>$menu,
]);
bot('SendMessage',[
'chat_id'=>$refid,
'text'=>"➕ <b>Sizda yangi <a href='tg://user?id=$cid'>taklif</a> bor</b>",
'parse_mode'=>'html',
'disable_web_page_preview'=>true,
]);
exit();
}
}
}
}


if($text=="🔙 Orqaga"){
sms($cid,"<b>👋 Assalomu Alaykum</b> <a href='tg://settings'>$name</a> !

<b>✉️ Bot kanal va guruhlarga faol obunachi yig'ib beradi.
Batafsil «📑 Yordam» menyusida</b>",$menu);
mysqli_query($connect,"UPDATE users SET step = 'none' WHERE id = $cid");
unlink("user/$cid.link");
unlink("user/$cid.step");
unlink("user/$cid.quan");
exit;
}

if((isset($message) or $data == "result") and $cid.$chat_id != $admin){
$co = $connect->query("SELECT * FROM `channels`");
$cs = mysqli_num_rows($co);
if(!empty($cs)){
$ad=[];
$i=1;
$nosubs=0;
while($a = $co->fetch_assoc()){
$ret = bot("getChatMember",[
"chat_id"=>$a['user'],
"user_id"=>$cid.$chat_id
]);
$stat = $ret->result->status;
$ism = bot('getChat',['chat_id'=>$a['user']])->result->title;
if($stat != "creator" and $stat != "administrator" and $stat != "member"){
$ad[]=['text'=>"$i - $ism",'url'=>"https://t.me/".str_replace('@','',$a['user'])];
$nosubs++;
$i++;
}
}
$keys=array_chunk($ad,1);
$keys[]=[['text'=>"✅ Tasdiqlash",'callback_data'=>"result"]];
$kb=json_encode(['inline_keyboard'=>$keys]);
if($data=="result"){
if($nosubs=="0"){
del();
sms($chat_id,"<b>👋 Assalomu Alaykum</b> <a href='tg://settings'>$name2</a> !

<b>✉️ Bot kanal va guruhlarga faol obunachi yig'ib beradi.
Batafsil «📑 Yordam» menyusida</b>",$menu);
$pul = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$ref2"))['balance'];
$referal = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$ref2"))['referal'];
$a = $pul+2;
$b = $referal+1;
mysqli_query($connect,"UPDATE users SET balance = $a WHERE id = $ref2");
mysqli_query($connect,"UPDATE users SET referal = $b WHERE id = $ref2");
$text = "✅ <b>Foydalanuvchi botimizdan foydalana boshladi!

Hisobingizga 2 ₱ qo'shildi!</b>";
sms($ref2,"$text",$menu);
del();
sms($chat_id,"<b>🖥️ Asosiy menyudasiz</b>",$m);
}else{
accl($qid,"⚠️ Siz hali kanalga obuna bo'lmadingiz!",1);
}
}
if($nosubs>0){
bot('sendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mid,
'text'=>"Botdan foydalanish uchun kanalga obuna bo'ling va « ✅ Tasdiqlash » tugmasini bosing!",
'reply_markup'=>$kb
]);
exit();
}
}
}


if($text=="📦 Mablag' yig'ish"){
sms($cid,"<b>📦 Mablag' yig'ish uchun oʻzingizga maqbul bo'lgan usulni tanlang.</b>",$collectFunds);
exit;
}

if($text=="🖇 Referal"){
$mess_id=bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/AvtoReaksiya_New/1658",
'caption'=>"<b>✅ XsObunachi Bot !

👥 Telegram kanal va guruhlariga faol oʻzbek obunachilar ko'paytirish uchun Telegramdagi yagona bot.
🚀 Botdan foydalaning va kanal va guruhingiz uchun tezda tekinga obunachi ko'paytiring.

🔗 https://t.me/$bot?start=client_{$cid}</b>",
'parse_mode'=>"html"
])->result->message_id;
bot('sendMessage',[
'chat_id'=>$cid,
'reply_to_message_id'=>$mess_id,
'text'=>"<b>👆 Yuqoridagi bannerni do'stlaringiz va kantaktlarinizga yoki guruhlarga tarqating sizni referalingiz orqali botga qo'shilgan odam uchun 2 ₽ beriladi.
✅ Siz botga taklif qilgan foydalanuvchilar hisobini to'ldirsa va to'ldirgan hisobining 2% qismi sizning hisobingizga tashlanadi.</b>",
'parse_mode'=>'html'
]);
exit();
}

if($text=="🎁 Bonus"){
$result = mysqli_query($connect,"SELECT * FROM daily_bonus WHERE user_id = $cid");
$rew = mysqli_fetch_assoc($result);
$random = mt_rand(5, 20) / 10;
if($rew){
sms($cid,"<b>😔 Siz bugungi kun uchun bonusni olib boʻlgansiz.</b>",null);
exit;
}else{
$new = $userInfo['balance'] + $random;
mysqli_query($connect,"UPDATE users SET balance = $new WHERE id = $cid");
mysqli_query($connect,"INSERT INTO daily_bonus(user_id,`date`) VALUES ($cid,'$sana')");
sms($cid,"<b>🎁 Tabriklaymiz sizga bonus berildi! $random ₽</b>",null);
exit;
}
}

if ($text == "📣 Obuna bo'lish") {
    sms($cid, "<b>👣 " . $setting['channel'] . " kanaliga kirib e'londagi kanallarga obuna bo'ling har bir kanalingiz uchun 1 ₽ beriladi.

☑️ Botdan chiqmagan holatda kanallarga obuna bo'lishni istasangiz pastdagi « ♻️ Shu yerda obuna » tugmasini bosing va sizga berilgan kanalga obuna bo'ling!

⚠️ Obuna bo‘lgan kanal yoki guruhlardan 15 kun davomida chiqib ketish mumkin emas!
🚫 Obunani 15 kundan oldin bekor qilish holati bo‘lsa jarima tarzida " . ($setting['subprice'] * 2) . " ₽ hisobingizdan olinadi!</b>", json_encode([
        'inline_keyboard' => [
            [['text' => "👣 Kanalga o'tish", 'url' => "https://t.me/" . str_ireplace('@', '', $setting['channel'])]],
            [['text' => "♻️ Shu yerda obuna", 'callback_data' => "subcribeHere"]]
        ]
    ]));
    exit;
}

if ($data == "subcribeHere") {
    bot('editMessageReplyMarkup', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "👣 Kanalga o'tish", 'url' => "https://t.me/" . str_ireplace('@', '', $setting['channel'])]],
                [['text' => "🔍 Kanal qidirlmoqda...", 'callback_data' => "loading"]]
            ]
        ])
    ]);
    sleep(2);   
    bot('editMessageReplyMarkup', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "👣 Kanalga o'tish", 'url' => "https://t.me/" . str_ireplace('@', '', $setting['channel'])]],
                [['text' => "♻️ Shu yerda obuna", 'callback_data' => "subcribeHere"]]
            ]
        ])
    ]);
    exit;
}

if($data == "payme") {
    del();
    sms($cid2, "<b>💵 Balansizni necha so'mga to'ldirmoqchisiz?
📰 Minimal miqdor: 1000 so'm</b>", $ort);
file_put_contents("user/$cid2.step","click");
}

if ($step == "click" and is_numeric($text)) {
if($text=="🔙 Orqaga"){
unlink("user/$cid.step");	
}else{
    if ($text >= 1000 and $text <= 10000000) {
        $fgetResponse = file_get_contents("https://hamyonlar.uz/api/create_invoice?shop_id=338&shop_key=8a9f420f8d4b48eef8b731776&amount=$text");
        $fget = json_decode($fgetResponse);
 if (isset($fget->order)) {
 bot('sendMessage',[
 'chat_id'=>$cid,
 'text'=>"<b>✅ Toʻlov miqdori qabul qilindi.
 
 ➕ Bot hisobingizga: ".number_format(($text/$setting['rub_rate']),2,',','\'')." ₽ oʻtkaziladi!

🔽 Endi esa pastdagi tugma orqali toʻlov qiling va toʻlovingizni tasdiqlang!</b>",
                'parse_mode' => 'html',
                'reply_markup' => json_encode([
                    'inline_keyboard' => [
                        [['text' => "💸 Toʻlovni amalga oshirish",'url'=>"{$fget->pay_url}"]],
                        [['text' => "☑️ Tasdiqlash", 'callback_data' => "jonime={$fget->order}"]],
                    ]
                ])              
            ]);
            exit;
        } else {
            sms($cid, "<b>➡️ To‘lov xavolasi yaratishda xatolik</b>", $ort);
        }
        exit;
    } else {
        sms($cid, "<b>⚠️ Toʻlov miqdori notoʻgʻri kiritilmoqda!

⬇️ Minimal toʻlov miqdori: 1000 soʻm

🔢 Boshqa miqdor kiriting.</b>", $ort);
    }
}
exit;
}

if (stripos($data, "jonime=") !== false) {
    $_order_ = explode("=", $data)[1];
if (mb_stripos(file_get_contents("hamyonpays.txt"), $_order_) !== false) {
        bot('answerCallbackQuery', [
            'callback_query_id' => $qid,
            'text' => "⚠️ To‘lov bajarilgan.",
            'show_alert' => true,
        ]);
    } elseif (($fget = json_decode(file_get_contents("https://hamyonlar.uz/merchant/{$_order_}/json"))) && $fget->payment->status == "paid") {
        $amount = $fget->payment->amount;
        $kabinet = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM users WHERE id = $cid2"));
$a = $kabinet['balance'] + ($amount / $setting['rub_rate']);
mysqli_query($connect, "UPDATE users SET balance = '$a' WHERE id = $cid2");
 file_put_contents("hamyonpays.txt", "\n$_order_", FILE_APPEND);
 del();
sms($cid2, "<b>✅ Hisobingizga ".number_format(($amount/$setting['rub_rate']),2,',','\'')." ₽ qo'shildi

@XsObunachiBot - biznesingiz hamkori!</b>", null);
    } else {
        bot('answerCallbackQuery', [
            'callback_query_id' => $qid,
            'text' => "⚠️ To‘lov bajarilmagan.",
            'show_alert' => true,
        ]);
    }
}
	

if ($text == "🔖 Topshiriqlar") {
    $query = $connect->query("SELECT * FROM `tasks` ORDER BY RAND() LIMIT 1");

    if ($query->num_rows > 0) { 
        $row = $query->fetch_assoc();
        $id = $row['id'];
        $url = $row['url'];
        $type = $row['type'];
        
        $userTasks = $connect->query("SELECT * FROM `userTask` WHERE id = '$id' AND user_id = '$cid'")->num_rows;
        
        if ($userTasks == 0) {
            $userTask = $connect->query("SELECT * FROM `userTask` WHERE id = '$id' AND user_id = '$cid' AND `status` = 'active'");
            if ($userTask->num_rows > 0) {
                $userTaskRow = $userTask->fetch_assoc();
                $uniqid = $userTaskRow['hkey'];
            } else {
                $uniqid = md5(time());
                $connect->query("INSERT INTO `userTask` (`user_id`, `id`, `url`, `hkey`) VALUES ('$cid', '$id', '$url', '$uniqid')");
            }
 $photom = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM tasks WHERE id = '$id'"))['purl'];
            $task = str_replace('bot.php', 'task.php?hash=' . $uniqid, "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME']);
 if ($type == "telegram") {
                bot('sendPhoto', [
                    'chat_id' => $cid,
                    'photo' => $photom,
                    'caption' => "<b>📢 Telegram kanalga obuna boʻling!\n\n❤️ Postlarga reaksiya bosing!\n💬 Ijobiy izoh qoldiring!\n🚀 Do‘stlaringizga ulashing!\n\n💰 2.0 ₽</b>",
                    'parse_mode' => 'html',
                    'reply_markup' => json_encode([
                        'inline_keyboard' => [
                            [['text' => "↘️ Topshiriqga o'tish", 'url' => $task]],
                            [['text' => "✅ Tekshirish", 'callback_data' => "checkTask=$uniqid"]]
                        ]
                    ])
                ]);
                exit;
            } elseif ($type == "instagram") {
                bot('sendPhoto', [
                    'chat_id' => $cid,
                    'photo' => $photom,
                    'caption' => "<b>✅ Instagram profilga obuna bo‘ling!\n\n❤️ So‘ngi qo‘yilgan reelsga like bosing!\n💬 Ijobiy izoh qoldiring!\n🚀 Do‘stlaringizga ulashing!\n⚠️ Videoni oxirigacha ko'ring!\n\n💰 2.0 ₽</b>",
                    'parse_mode' => 'html',
                    'reply_markup' => json_encode([
                        'inline_keyboard' => [
                            [['text' => "↘️ Topshiriqga o'tish", 'url' => $task]],
                            [['text' => "✅ Tekshirish", 'callback_data' => "checkTask=$uniqid"]]
                        ]
                    ])
                ]);
                exit;
            }
        }
    }    
    $task = str_replace('bot.php', 'notask.php', "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME']);
    bot('sendMessage', [
        'chat_id' => $cid,
        'text' => "<b>😔 Kechirasiz topshiriqlar tugadi.</b>",
        'parse_mode' => 'html',
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "➕ Topshiriq qo'shish", 'web_app' => ['url' => $task]]]
            ]
        ])
    ]);
    exit;
}



if(stripos($data,"checkTask=")!==false){
$hash_key=explode("=",$data)[1];
$query=$connect->query("SELECT * FROM `userTask` WHERE `hkey` = '$hash_key'");
$row=$query->fetch_assoc();
if($query->num_rows > 0){
$status=$row['status'];
if($status=="done"){
del();
$connect->query("UPDATE users SET balance = balance + 2 WHERE id = $chat_id");
$connect->query("UPDATE `userTask` SET `status` = 'checked' WHERE `hkey` = '$hash_key'");
sms($chat_id,"<b>✅ Muvaffaqiyatli bajarildi. +2 ₽</b>",null);
}else accl($qid,"⚠️ Topshiriq bajarilmagan !",1);
}else accl($qid,"⚠️ Topshiriq topilmadi !",1);
}


$bomba = json_encode([
    'inline_keyboard' => [
        [
        ["text" => "2 $valyuta", "callback_data" => "bet0_2"],
            ["text" => "5 $valyuta", "callback_data" => "bet0_5"],
            ["text" => "10 $valyuta", "callback_data" => "bet0_10"],
            ["text" => "15 $valyuta", "callback_data" => "bet0_15"],
            ["text" => "25 $valyuta", "callback_data" => "bet0_25"]
        ],
        [
            ["text" => "40 $valyuta", "callback_data" => "bet0_40"],
            ["text" => "50 $valyuta", "callback_data" => "bet0_50"],
            ["text" => "65 $valyuta", "callback_data" => "bet0_65"],
            ["text" => "80 $valyuta", "callback_data" => "bet0_80"],
            ["text" => "100 $valyuta", "callback_data" => "bet0_100"]
        ],
        [
            ["text" => "200 $valyuta", "callback_data" => "bet0_200"],
            ["text" => "300 $valyuta", "callback_data" => "bet0_300"],
            ["text" => "400 $valyuta", "callback_data" => "bet0_400"],
            ["text" => "500 $valyuta", "callback_data" => "bet0_500"]
        ],
        [
            ["text" => "600 $valyuta", "callback_data" => "bet0_600"],
            ["text" => "750 $valyuta", "callback_data" => "bet0_750"],
            ["text" => "900 $valyuta", "callback_data" => "bet0_900"],
            ["text" => "1000 $valyuta", "callback_data" => "bet0_1000"]
        ],
    ]
]);

if ($text == "💣 Xavfli bomba") {
    bot('sendPhoto', [
        'chat_id' => $cid,
        'photo' => "https://t.me/botlar3un/351",
        'caption' => "<b>💣 Xavfli bomba

📈 O'yin orqali pulingizni 5Xgacha ko'paytirishingiz mumkin.
✅ O'yinni boshlash uchun garov miqdorini tanlang!</b>",
        'parse_mode' => 'html',
        'reply_markup' => $bomba,
    ]);
exit();
}
$balance = $userInfo['balance'];
if (strpos($data, 'bet0_') === 0) {
    $tikilgan = str_replace('bet0_', '', $data); 
    $user_id = $cid2;   
   if ($balance >= $tikilgan) {        
        $new_balance = $balance - $tikilgan;
         mysqli_query($connect,"UPDATE users SET balance = $new_balance WHERE id = $user_id");       
        $values = array_fill(0, 12, "💣"); 
        for ($i = 1; $i <= 5; $i++) { 
            $values[array_rand($values)] = $i . "X";
        }
        shuffle($values);   
        $keyboard = json_encode([
            'inline_keyboard' => array_chunk(array_map(function ($index) {
                return ['text' => '■', 'callback_data' => "grid_$index"];
            }, range(0, 11)), 4)
        ]);        
        bot('editMessageCaption', [
            'chat_id' => $cid2,
            'message_id'=>$mid2,
            'photo' => "https://t.me/botlar3un/351",
            'caption' => "<b>Xavfli Bomba O'yini: Yutish va Yutqazish! 💣💰

O'yin davomida siz tasodifiy belgilarni tanlaysiz:

💣: Agar bomba tushsa, yutqazasiz va tikilgan puldan ayrilasiz!
1X: Bu belgi tushganda pulingiz o'zgarishsiz qoladi.
2X: Agar 2X tushsa, pulingiz 2 barobarga ko'payadi!
5X: Tanlasangiz, pulingiz 5 barobarga oshadi!

Har bir tugmani bosish sizning shansingizni oshiradi! O'yinda omad tilaymiz! 🎉

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
            'reply_markup' => $keyboard,
            'parse_mode' => 'html',
        ]);        
        mkdir("game_data");
        file_put_contents("game_data/$user_id.json", json_encode([
            'values' => $values,
            'keyboard' => $keyboard,
            'tikilgan' => $tikilgan
        ]));
    } else {
        bot('answerCallbackQuery', [
            'callback_query_id' => $qid,
            'text' => "⚠️ Hisobingizda yetarli mablag' mavjud emas!",
            'show_alert' => true,
        ]);
    }
}


if (strpos($data, 'grid_') === 0) {
    $index = str_replace('grid_', '', $data); 
    $game_data = json_decode(file_get_contents("game_data/$cid2.json"), true);
    $values = $game_data['values'];
    $tikilgan = $game_data['tikilgan'];  
    $tanlangan = $values[$index];
    $reaction = ""; 
    $yutuq = 0; 	
    bot('answerCallbackQuery', [
        'callback_query_id' => $qid,
        'text' => "🏷 Tanladingiz: $tanlangan",
        'show_alert' => true,
    ]);    
    if ($tanlangan === "💣") {
        $reaction = "💣 Afsus, siz yutqazdingiz! Bombaga tushib qoldingiz, lekin bu faqat bir urinish edi. Keyingi safar omadingizni yana sinab ko'ring va katta yutuqqa erishing!";
    } elseif ($tanlangan === "1X") {
        $reaction = "🙂 1X Siz yutqazmadingiz, lekin bu safar hisob o'zgarmadi. Omadingizni yana sinab ko'ring va katta yutuqqa erishing!";
        $yutuq = $tikilgan; 
    } elseif ($tanlangan === "2X") {
        $reaction = "☺️ 2X Ajoyib! Sizning pulingiz 2 barobarga oshdi! Omadingizni yana bir bor sinab ko'ring va yanada katta yutuqqa erishing!\n🎁 Sizning yutug'ingiz: " . ($tikilgan * 2);
        $yutuq = $tikilgan * 2;
    } elseif ($tanlangan === "3X") {
        $reaction = "🔥 Zo'r! Hisobingiz 3 barobarga oshdi!\n🎁 Sizning yutug'ingiz: " . ($tikilgan * 3);
        $yutuq = $tikilgan * 3;
    } elseif ($tanlangan === "4X") {
        $reaction = "💎 Fantastik! Hisobingiz 4 barobarga oshdi!\n🎁 Sizning yutug'ingiz: " . ($tikilgan * 4);
        $yutuq = $tikilgan * 4;
    } elseif ($tanlangan === "5X") {
        $reaction = "😱 5X Super! Sizning pulingiz 5 barobarga oshdi! Bu haqiqiy yutuq! Yana urinib ko'ring va yanada ko'proq g'alabalarga erishing!\n🎁 Sizning yutug'ingiz: " . ($tikilgan * 5);
        $yutuq = $tikilgan * 5;
    }      
    $new_balance = ($tanlangan === "💣") ? $balance : $balance + $yutuq;
    mysqli_query($connect,"UPDATE users SET balance = $new_balance WHERE id = $cid2");    
    $new_keyboard = [];
    foreach ($values as $i => $value) {        
        $new_keyboard[] = [
            'text' => $value, 
            'callback_data' => "$i", 
        ];
    }
    
    $new_keyboard = array_chunk($new_keyboard, 4);
    $game_data['values'] = $values; 
    file_put_contents("game_data/$cid2.json", json_encode($game_data));    
    bot('editMessageCaption', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'caption' => "<b>$reaction</b>\n\n<b>🧰 Hisobingiz: $new_balance $valyuta</b>",
        'parse_mode' => 'html',
    ]);   
    bot('editMessageReplyMarkup', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
        'reply_markup' => json_encode(['inline_keyboard' => $new_keyboard]),
    ]);
}

//<---- @endi_kulmiman ---->//
$step = $userInfo['step'];
$balance = $userInfo['balance'];
if($text=="🛒 Buyurtma berish"){
$minimal=floor($userInfo['balance']/$setting['subprice']);
if($minimal>=$setting['min_order']){
sms($cid,"<b>🧰 Hisobingiz: ".$userInfo['balance']." ₽

👥 Nechta obunachi ko'paytirishni xohlasangiz kiriting, 1 ta obunachi narxi = ".$setting['subprice']." ₽.
❗️ Botda eng kam buyurtma berish miqdori: ".$setting['min_order']." dona

☑️ Siz uchun eng ko'p buyurtma obunachiga buyurtma berish miqdori: $minimal dona</b>",$ort);
mysqli_query($connect,"UPDATE users SET step = 'quantity' WHERE id = $cid");
exit();
}else{
sms($cid,"<b>🧰 Hisobingiz: ".$userInfo['balance']." ₽

👥 Nechta obunachi ko'paytirishni xohlasangiz kiriting, 1 ta obunachi narxi = ".$setting['subprice']." ₽.
❗️ Botda eng kam buyurtma berish miqdori: ".$setting['min_order']." dona

⚠️ Sizning hisobingizda minimal buyurtma berish uchun yetarli mablag' mavjud emas!</b>",$menu);
exit();
}
}

if($step=="quantity"){
if($text>=$setting['min_order']){
$narx=$text*$setting['subprice'];
if($balance>=$narx){
put("user/$cid.quan",$text);
sms($cid,"<b>✅ Kanal yoki guruhingiz ommaviy havolasini yozib yuboring.</b>

❕ Namuna: ".$setting['channel']."");
mysqli_query($connect,"UPDATE users SET step = 'link' WHERE id = $cid");
exit;
}else{
sms($cid,"<b>⚠️ Ushbu buyruq mavjud emas!</b>",null);
exit;
}
}else{
sms($cid,"<b>⚠️ Kamida 10 ta odam buyurtma berishingiz kerak.</b>",null);
exit;
}
}

if($step=="link"){
if(mb_stripos($text,"@")!==false){
$quan=get("user/$cid.quan");
$narx=$quan*$setting['subprice'];
if($balance>=$narx){
put("user/$cid.link",$text);
sms($cid,"<b>✅ Buyurtma ma'lumoti ko'rib chiqing.

👥 Buyurtma soni: $quan dona
👣 Havola: $text
🔖 Narxi: $narx ₽
🧰 Hisobingiz: ".$userInfo['balance']." ₽

⚠️ @$bot ni kanalingizga admin qiling va «✅ Tasdiqlash» tugmasini bosing.</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"🛡 Kanalga admin qilish",'url'=>"https://t.me/$bot?startchannel=on&admin=change_info+delete_messages+anonymous+restrict_members+pin_messages+manage_video_chats+promote_members+invite_users+edit_messages+post_messages+manage_video_chats"]],
[['text'=>"✅ Tasdiqlash",'callback_data'=>"confirm"]],
[['text'=>"❌ Bekor qilish",'callback_data'=>"result"]]
]]));
mysqli_query($connect,"UPDATE users SET step = 'none' WHERE id = $cid");
exit;
}else{
sms($cid,"<b>⛔️ Hisobingizda mablag' yetarli emas.</b>",null);
exit;
}
}else{
sms($cid,"<b>❗️ Manzil ".$setting['channel']." ko'rinishda bo'lishi kerak.</b>

<i>Qayta urinib ko'ring:</i>",null);
exit;
}
}




if($data=="confirm"){
$link=get("user/$chat_id.link");
$quan=get("user/$chat_id.quan");
if(getAdmin($link)!=true){
bot('answerCallbackQuery',[
'callback_query_id'=>$qid,
'text'=>"⚠️ Bot kanalda admin emas iltimos buyurtmani rasmiylashtirish uchun botni kanalga admin qiling.!",
'show_alert'=>true,
]);
}else{
del();
$channelInfo = bot('getChat',['chat_id'=>$link]);
$chan_id = $channelInfo->result->id;
mysqli_query($connect,"INSERT INTO orders (user_id,quantity,link,done,channel) VALUES ('$chat_id','$quan','$link','0','$chan_id')");
$order_id = mysqli_insert_id($connect);
$new_balance = $balance - $quan;
mysqli_query($connect,"UPDATE users SET balance = $new_balance WHERE id = $uid2");
mkdir("photo");
$botToken = "8016590501:AAFW0JRUymTKp36xdZk3qPLtrDxYNS3y1Ms";
$getChatUrl = "https://api.telegram.org/bot$botToken/getChat?chat_id=$link";
$response = file_get_contents($getChatUrl);
$chatData = json_decode($response, true);
 if (isset($chatData['result']['photo'])) {
            $photo = $chatData['result']['photo'];
            $fileId = $photo['big_file_id'] ?? $photo['small_file_id'];
            $getFileUrl = "https://api.telegram.org/bot$botToken/getFile?file_id=$fileId";
            $fileResponse = file_get_contents($getFileUrl);
            $fileData = json_decode($fileResponse, true);
            if (isset($fileData['result']['file_path'])) {
                $filePath = $fileData['result']['file_path'];
                $fileUrl = "https://api.telegram.org/file/bot$botToken/$filePath";
                $localFilePath = 'photo/' . basename($filePath);
                file_put_contents($localFilePath, file_get_contents($fileUrl));
$mess_id = bot('sendPhoto',[
'chat_id'=>$setting['channel'],
'photo' => new CURLFile(realpath($localFilePath)),
'caption'=>"<b>🆔 ID Raqami:</b> $chan_id
<b>📝 Nomi:</b> ".$channelInfo->result->title."
<b>📌 Buyurtma soni:</b> $quan ta
<b>✅ Bajarildi:</b> 0 ta
<b>🔑 Usernamesi:</b> $link
<b>🔐 Buyurtma raqami:</b> $order_id",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛍️ Kanal",'url'=>"https://t.me/".str_ireplace('@','',$link)]],
[['text'=>"✅ Tasdiqlash",'callback_data'=>"tekshir=$order_id"],['text'=>"🤖 Bot",'url'=>"https://t.me/$bot"]]
]
])
])->result->message_id;
mysqli_query($connect,"UPDATE orders SET mess_id = '$mess_id' WHERE id = $order_id");
mysqli_query($connect,"UPDATE orders SET rasmi = '$localFilePath' WHERE id = $order_id");
sms($cid2,"<b>✅ Qabul qilindi. Botni Adminlikdan olmang aks holda sizning buyurtmangiz bekor qilinadi.

🔐 Buyurtma raqami: $order_id</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"👀 Buyurtmani ko'rish",'url'=>"https://t.me/Xs_Buyurtma//$mess_id"]]
]
]));
bot('sendMessage',[
'chat_id'=>$cid2,
'text'=>"<b>🏡 Bosh menyu ochildi !</b>",
'parse_mode'=>'html',
'reply_markup'=>$menu,
]);
unlink("user/$cid2.step");
}
}}}

if(mb_stripos($data,"tekshir=")!==false){
$order_id = explode("=",$data)[1];
$result = mysqli_query($connect,"SELECT * FROM users WHERE id = $uid2");
$user = mysqli_fetch_assoc($result);
if($user){
$rew = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM orders WHERE id = $order_id"));
if($rew){
if($rew['quantity']!=$rew['done']){
$ress = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $uid2 AND order_id = $order_id"));
if($ress['status'] != "taken"){
$getMemebership = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$rew['channel']."&user_id=".$uid2));
$stat=$getMemebership->result->status;
if($stat=='member' or $stat=='creator' or $stat=='administrator'){
$new_balance = $user['balance'] + $setting['subprice'];
mysqli_query($connect,"UPDATE users SET balance = $new_balance WHERE id = $uid2");
accl($qid,"✅ Obuna bo'ldingiz !

💰 ".$user['balance']." ₽ + ".$setting['subprice']." ₽ = $new_balance ₽",1);
$channelInfo = bot('getChat',['chat_id'=>$rew['channel']]);
$done = $rew['done']+1;
if($rew['quantity']==$done){
bot('deleteMessage',[
'chat_id'=>$setting['channel'],
'message_id'=>$rew['mess_id'],
]);
sms($rew['user_id'],"<b>✅ Buyurtmangiz muvaffaqiyatli yakunlandi!

🔐 Buyurtma raqami: $order_id
👥 Buyurtma soni: ".$rew['quantity']."
👣 Havola: ".$rew['link']."</b>");
mysqli_query($connect,"DELETE FROM orders WHERE id = $order_id");
mysqli_query($connect,"DELETE FROM subcriptions WHERE order_id = $order_id");
}else{
bot('editMessageCaption',[
'chat_id'=>$setting['channel'],
'message_id'=>$rew['mess_id'],
'caption'=>"<b>🆔 ID Raqami:</b> ".$rew['channel']."
<b>📝 Nomi:</b> ".$channelInfo->result->title."
<b>📌 Buyurtma soni:</b> ".$rew['quantity']." ta
<b>✅ Bajarildi:</b> $done ta
<b>🔑 Usernamesi:</b> ".$rew['link']."
<b>🔐 Buyurtma raqami:</b> $order_id",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🛍️ Kanal",'url'=>"https://t.me/".str_ireplace('@','',$rew['link'])]],
[['text'=>"✅ Tasdiqlash",'callback_data'=>"tekshir=$order_id"],['text'=>"🤖 Bot",'url'=>"https://t.me/$bot"]]
]
])
]);
mysqli_query($connect,"UPDATE orders SET done = '$done' WHERE id = $order_id");
$timestamp=date();
mysqli_query($connect,"INSERT INTO subcriptions(`user_id`,`order_id`,`status`,`create_date`) VALUES ('$uid2','$order_id','taken','$timestamp')");
}
}else{
accl($qid,"🚫 Siz ushbu kanalga obuna bo'lmagansiz!",1);
}
}else{
accl($qid,"⚠️ Ushbu kanalga oldin obuna bo'lgansiz !",1);
}
}else{
accl($qid,"✅ Buyurtma tugallangan!",1);
}
}else{
accl($qid,"⚠️ Buyurtma mavjud emas!");
}
}
}

//<---- @endi_kulmiman ---->//

if($text=="💳 Hisobim"){
$orders=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM orders WHERE user_id = $cid"));
$subcribe=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $cid"));
$subcribe_taken=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $cid AND `status` = 'taken'"));
sms($cid,"<b>🧰 Hisobingiz: ".$userInfo['balance']." ₽
👣 Doʻstlaringiz: ".$userInfo['referal']." dona
🔕 Umumiy obuna: $subcribe dona
🔔 Faol obuna: $subcribe_taken dona
🆔 Id raqamingiz:</b> <code>$user_id</code>",json_encode([
'inline_keyboard'=>[
[['text'=>"🏦 Hisob to'ldirish",'callback_data'=>"menu=tolov"]],
[['text'=>"♻️ Mablag' ko'chirish",'callback_data'=>"menu=transferMoney"]]
]]));
exit;
}

if(mb_stripos($data,"menu=")!==false){
$res=explode("=",$data)[1];
if($res=="tolov"){
$cp=mysqli_query($connect,"SELECT * FROM tolov");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
//$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"menu=payBot=".$a['id'].""];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"🔵 Payme (Avto)",'callback_data'=>"payme"]];
$keys[]=[['text'=>"👨🏼‍💻 Admin orqali hisob to'ldirish",'url'=>"tg://user?id=$admin"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
if(!$c){
accl($qid,"To'lov tizimlari mavjud emas!",1);
}else{
edit($chat_id,$message_id,"<b>☑️ O'zingizga qulay bo'lgan to'lov turini tanlang.</b>",$jkb);
}
}elseif($res=="payBott"){
$oi=explode("=",$data)[2];
del();
sms($chat_id,"<b>❓ Siz botdagi hisobingizga qancha pul kiritmoqchisiz?

• Rubl kursi: 1 ₽ uchun ".$setting['rub_rate']." so'm
• Hisobingizdagi pullarning muddati tugamaydi.
• Hisobingizga kiritmoqchi bo'lgan summangizni O'zbek so'mida kiriting.
• Minimal miqdor: 2000 so'm</b>",$ort);
mysqli_query($connect,"UPDATE users SET step='payBot-$oi' WHERE id = $chat_id");
}elseif($res=="transferMoney"){
del();
sms($chat_id,"<b>☑️ Hisobingizdagi mablag'ni boshqa hisobga ko'chirish uchun ko'chirmoqchi bo'lgan hisobning botdagi id raqamini yuboring!</b>",$ort);
mysqli_query($connect,"UPDATE users SET step='transferMoney' WHERE id = $chat_id");
}elseif($res=="exit"){
$orders=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM orders WHERE user_id = $chat_id"));
$subcribe=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $chat_id"));
$subcribe_taken=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $chat_id AND `status` = 'taken'"));
edit($chat_id,$message_id,"<b>🧰 Hisobingiz: ".$userInfo['balance']." ₽
👣 Doʻstlaringiz: ".$userInfo['referal']." dona
🔕 Umumiy obuna: $subcribe dona
🔔 Faol obuna: $subcribe_taken dona
🆔 Id raqamingiz:</b> <code>$user_id</code>",json_encode([
'inline_keyboard'=>[
[['text'=>"🏦 Hisob to'ldirish",'callback_data'=>"menu=tolov"]],
[['text'=>"♻️ Mablag' ko'chirish",'callback_data'=>"menu=transferMoney"]]
]]));
}
}

if($step=="transferMoney"){
$result=mysqli_query($connect,"SELECT * FROM users WHERE user_id = $text");
$row=mysqli_fetch_assoc($result);
if($row){
$tg_id=$row['id'];
$uname=bot('getchat',['chat_id'=>$tg_id])->result->first_name;
sms($cid,"<b>☑️ Topildi: <a href='tg://user?id=$tg_id'>$uname</a>

✅ To'g'ri bo'lsa tasdiqlash tugmasini bosing!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"✅ Tasdiqlash",'callback_data'=>"transConfirm-$tg_id"]]
]]));
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
exit;
}else{
sms($cid,"<b>🚫 Kiritgan id raqamda foydalanuvchi topilmadi!</b>");
exit;
}
}

if(mb_stripos($data,"transConfirm-")!==false){
$tg_id=explode("-",$data)[1];
del();
sms($chat_id,"<b>❕ Do'stingiz hisobini to'ldirmoqchi bo'lgan pul miqdorini kiriting.

🧰 Hisobingiz: $balance ₽</b>",$ort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id = $chat_id");
exit;
}

if(mb_stripos($step,"transConfirm-")!==false){
$tg_id=explode("-",$step)[1];
if($balance >= $text){
$rew=mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM users WHERE id = $tg_id"));
$new2=$rew['balance']+$text;
mysqli_query($connect,"UPDATE users SET balance = $new2 WHERE id = $tg_id");
$new=$balance-$text;
mysqli_query($connect,"UPDATE users SET balance = $new WHERE id = $cid");
sms($tg_id,"<b>☑️ Sizning hisobingizga mablag' ko'chirildi!

💰 Ko'chirildi: ".number_format($text,2,".","'")." ₽
🧰 Hisobingiz ".number_format($new2,2,".","'")." ₽
👤 Do'stingiz: $name</b>");
sms($cid,"<b>✅ Mablag' ko'chirish muvaffaqiyatli yakunlandi.

🧰 Hisobingiz: ".number_format($new,2,".","'")." ₽</b>",$ort);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
exit;
}else{
sms($cid,"<b>⛔️ Hisobingizda mablag' yetarli emas.

🧰 Hisobingiz: $balance ₽</b>");
exit;
}
}

if(mb_stripos($step,"payBot-")!==false){
if($text=="🔙 Orqaga"){
}else{
mysqli_query($connect,"UPDATE users SET step='sumamount-$oi' WHERE id = $cid");
if($text >= 2000){
$oi=explode("-",$step)[1];
$cp=mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM tolov WHERE id = $oi"));
$nom=enc('decode',$cp['name']);
sms($cid,"<b>✅ Hisob to'ldirish uchun tanlangan to'lov tizimi orqali biz bergan hisob raqamiga to'lov qiling !

📌 Turi ".explode(" ",$nom)[1]."
📌 Karta Raqami ".$cp['card']."
👨‍💻 Hisob egasi: Adham Mengaliyev
📌 To'lov midori: ".number_format($text,2,',','\'')." so'm 
💰 Hisobingizga tushadi: ".number_format(($text/$setting['rub_rate']),2,',','\'')." ₽

⚠️ Marxamat to'lov qiling va 🖼 Toʻlovingizni chek rasmini yuboring:</b>",$ort);
mysqli_query($connect,"UPDATE users SET step='sumamount-$oi' WHERE id = $cid");
exit;
}else{
sms($cid,"<b>⚠️ Minimal yani eng kam hisob toʻldirish 2000 so'm</b>");
exit;
}
}
}


        



//<---- @endi_kulmiman ---->//

if($text=="🎮 O'yinlar"){
sms($cid,"<b>🎮 Oʻzingizga ma'qul boʻlgan oʻyinni tanlang</b>",$game);
exit;
}

if($text=="🎟 LOTORIYA"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/AvtoReaksiya_New/2039",
'caption'=>"<b>🎮 O'yinlar

📝 Lotoriya o'yini orqali hisobingizdagi pulni 2 barobargacha ko'paytirib olishingiz mumkin.
✅ O'ynash uchun pastdagi pul miqdoridan o'yinga tikishni istagan to'lovingizni tanlang.

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"2 ₽",'callback_data'=>"lotoreya-2"],['text'=>"5 ₽",'callback_data'=>"lotoreya-5"],['text'=>"10 ₽",'callback_data'=>"lotoreya-10"],['text'=>"15 ₽",'callback_data'=>"lotoreya-15"],['text'=>"25 ₽",'callback_data'=>"lotoreya-25"]],
[['text'=>"40 ₽",'callback_data'=>"lotoreya-40"],['text'=>"50 ₽",'callback_data'=>"lotoreya-50"],['text'=>"65 ₽",'callback_data'=>"lotoreya-65"],['text'=>"80 ₽",'callback_data'=>"lotoreya-80"],['text'=>"100 ₽",'callback_data'=>"lotoreya-100"]],
[['text'=>"200 ₽",'callback_data'=>"lotoreya-200"],['text'=>"400 ₽",'callback_data'=>"lotoreya-400"],['text'=>"800 ₽",'callback_data'=>"lotoreya-800"],['text'=>"1000 ₽",'callback_data'=>"lotoreya-1000"]],
]
])
]);
exit;
}

if($text=="🎯 DARTS"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/AvtoReaksiya_New/2040",
'caption'=>"<b>🎯 DARTS

📝 Darts o'yini orqali hisobingizdagi pulni 2 barobargacha ko'paytirib olishingiz mumkin.
✅ O'ynash uchun pastdagi pul miqdoridan o'yinga tikishni istagan to'lovingizni tanlang.
🚀 Yutuqning hisoblash koifsentini suratda ko'rishingiz mumkin!

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"2 ₽",'callback_data'=>"darts-2"],['text'=>"5 ₽",'callback_data'=>"darts-5"],['text'=>"10 ₽",'callback_data'=>"darts-10"],['text'=>"15 ₽",'callback_data'=>"darts-15"],['text'=>"25 ₽",'callback_data'=>"darts-25"]],
[['text'=>"40 ₽",'callback_data'=>"darts-40"],['text'=>"50 ₽",'callback_data'=>"darts-50"],['text'=>"65 ₽",'callback_data'=>"darts-65"],['text'=>"80 ₽",'callback_data'=>"darts-80"],['text'=>"100 ₽",'callback_data'=>"darts-100"]],
[['text'=>"200 ₽",'callback_data'=>"darts-200"],['text'=>"400 ₽",'callback_data'=>"darts-400"],['text'=>"800 ₽",'callback_data'=>"darts-800"],['text'=>"1000 ₽",'callback_data'=>"darts-1000"]],
]
])
]);
exit;
}

if($text=="🎲 DOMINO"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/AvtoReaksiya_New/2042",
'caption'=>"<b>🎲 DOMINO

📝 Domino o'yini orqali hisobingizdagi pulni 2 barobargacha ko'paytirib olishingiz mumkin.
✅ O'ynash uchun pastdagi pul miqdoridan o'yinga tikishni istagan to'lovingizni tanlang.
🚀 Yutuqning hisoblash koifsentini suratda ko'rishingiz mumkin!

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"2 ₽",'callback_data'=>"domino-2"],['text'=>"5 ₽",'callback_data'=>"domino-5"],['text'=>"10 ₽",'callback_data'=>"domino-10"],['text'=>"15 ₽",'callback_data'=>"domino-15"],['text'=>"25 ₽",'callback_data'=>"domino-25"]],
[['text'=>"40 ₽",'callback_data'=>"domino-40"],['text'=>"50 ₽",'callback_data'=>"domino-50"],['text'=>"65 ₽",'callback_data'=>"domino-65"],['text'=>"80 ₽",'callback_data'=>"domino-80"],['text'=>"100 ₽",'callback_data'=>"domino-100"]],
[['text'=>"200 ₽",'callback_data'=>"domino-200"],['text'=>"400 ₽",'callback_data'=>"domino-400"],['text'=>"800 ₽",'callback_data'=>"domino-800"],['text'=>"1000 ₽",'callback_data'=>"domino-1000"]],
]
])
]);
exit;
}

if($text=="🏀 BASKETBOL"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/AvtoReaksiya_New/2041",
'caption'=>"<b>🏀 BASKETBOL

📝 Basketbol o'yini orqali hisobingizdagi pulni 2 barobargacha ko'paytirib olishingiz mumkin.
✅ O'ynash uchun pastdagi pul miqdoridan o'yinga tikishni istagan to'lovingizni tanlang.
🚀 To'pni savatga tushira olsangiz tikkan pulingiz 2 barobarga ko'payadi aksincha bo'lsa yutqazasiz!

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"2 ₽",'callback_data'=>"basketball-2"],['text'=>"5 ₽",'callback_data'=>"basketball-5"],['text'=>"10 ₽",'callback_data'=>"basketball-10"],['text'=>"15 ₽",'callback_data'=>"basketball-15"],['text'=>"25 ₽",'callback_data'=>"basketball-25"]],
[['text'=>"40 ₽",'callback_data'=>"basketball-40"],['text'=>"50 ₽",'callback_data'=>"basketball-50"],['text'=>"65 ₽",'callback_data'=>"basketball-65"],['text'=>"80 ₽",'callback_data'=>"basketball-80"],['text'=>"100 ₽",'callback_data'=>"basketball-100"]],
[['text'=>"200 ₽",'callback_data'=>"basketball-200"],['text'=>"400 ₽",'callback_data'=>"basketball-400"],['text'=>"800 ₽",'callback_data'=>"basketball-800"],['text'=>"1000 ₽",'callback_data'=>"basketball-1000"]],
]
])
]);
exit;
}

if($text=="🎳 BOWLING"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/AvtoReaksiya_New/2043",
'caption'=>"<b>🎳 BOWLING

📝 Bowling o'yini orqali hisobingizdagi pulni 2 barobargacha ko'paytirib olishingiz mumkin.
✅ O'ynash uchun pastdagi pul miqdoridan o'yinga tikishni istagan to'lovingizni tanlang.

🚀 O'yin kaifsentlari haqida malumot !

Hammasi yiqildi: 2x
5 ta yiqildi: 1.5x
4 ta yiqildi: 1x
3 ta yiqildi: 0.5x
1 ta yiqildi: 0.25x
Yiqilmadi: 0x

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"2 ₽",'callback_data'=>"bowling-2"],['text'=>"5 ₽",'callback_data'=>"bowling-5"],['text'=>"10 ₽",'callback_data'=>"bowling-10"],['text'=>"15 ₽",'callback_data'=>"bowling-15"],['text'=>"25 ₽",'callback_data'=>"bowling-25"]],
[['text'=>"40 ₽",'callback_data'=>"bowling-40"],['text'=>"50 ₽",'callback_data'=>"bowling-50"],['text'=>"65 ₽",'callback_data'=>"bowling-65"],['text'=>"80 ₽",'callback_data'=>"bowling-80"],['text'=>"100 ₽",'callback_data'=>"bowling-100"]],
[['text'=>"200 ₽",'callback_data'=>"bowling-200"],['text'=>"400 ₽",'callback_data'=>"bowling-400"],['text'=>"800 ₽",'callback_data'=>"bowling-800"],['text'=>"1000 ₽",'callback_data'=>"bowling-1000"]],
]
])
]);
exit;
}

if($text=="⚽️ FUTBOL"){
bot('sendPhoto',[
'chat_id'=>$cid,
'photo'=>"https://t.me/only_sadiy/21",
'caption'=>"<b>⚽️ FUTBOL

📝 Futbol o'yini orqali hisobingizdagi pulni 2 barobargacha ko'paytirib olishingiz mumkin.
✅ O'ynash uchun pastdagi pul miqdoridan o'yinga tikishni istagan to'lovingizni tanlang.

⚽️ O'yin kaifsentlari haqida malumot !
Gool (90°): 2x
Gool (To'sin): 1.5x
Gool: 1x
Gool emas (To'sin): 0.5x
Gool emas: 0x

⚠️ Tugmani bosishingiz bilan hisobingizdan kerakli pul miqdori yichib olinadi!</b>",
'parse_mode'=>"html",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"2 ₽",'callback_data'=>"football-2"],['text'=>"5 ₽",'callback_data'=>"football-5"],['text'=>"10 ₽",'callback_data'=>"football-10"],['text'=>"15 ₽",'callback_data'=>"football-15"],['text'=>"25 ₽",'callback_data'=>"football-25"]],
[['text'=>"40 ₽",'callback_data'=>"football-40"],['text'=>"50 ₽",'callback_data'=>"football-50"],['text'=>"65 ₽",'callback_data'=>"football-65"],['text'=>"80 ₽",'callback_data'=>"football-80"],['text'=>"100 ₽",'callback_data'=>"football-100"]],
[['text'=>"200 ₽",'callback_data'=>"football-200"],['text'=>"400 ₽",'callback_data'=>"football-400"],['text'=>"800 ₽",'callback_data'=>"football-800"],['text'=>"1000 ₽",'callback_data'=>"football-1000"]],
]
])
]);
exit;
}

if(mb_stripos($data,"lotoreya-")!==false){
$amount = explode("-",$data)[1];
if($balance >= $amount){
del();
if($amount=="2"){
$array = ['0','2','1.2','1','0','0.5','0.2','0.8','0','0','1.3','1.5','0','2','0.7','1.8','0','2','1.2','1'];
}elseif($amount=="5"){
$array = ['0','2','4.2','4','0','5','3.2','3','4.5','3.5','1.5','3.8','0','5','2.7','3.8','0','5','0','1'];
}elseif($amount=="10"){
$array = ['0','8','9','6','0','5','5.5','7','7.5','8.5','20','10','0','9.5','0','15','7.6','9.5','0','10'];
}elseif($amount=="15"){
$array = ['0','9','11','12','0','15','12.5','13','14.5','15','0','10','0','9.5','0','30','11.5','9.5','0','20'];
}elseif($amount=="25"){
$array = ['0','20','21','22','20','25','50','30','27','30','0','25','0','20','0','30','0','50','0','20'];
}elseif($amount=="40"){
$array = ['0','40','41','35','38','40','80','45','60','25','0','25','0','50','0','40','0','30','0','20'];
}elseif($amount=="50"){
$array = ['0','40','41','35','58','100','80','45','60','25','0','55','0','50','0','45','0','100','0','20'];
}elseif($amount=="65"){
$array = ['0','70','60','65','50','120','45','30','60','25','0','55','0','50','0','45','0','100','0','20'];
}elseif($amount=="80"){
$array = ['0','70','60','65','50','160','65','30','60','25','0','55','0','100','0','45','0','90','0','20'];
}elseif($amount=="100"){
$array = ['0','90','100','85','50','200','105','100','60','200','0','55','0','120','0','80','0','90','0','60'];
}elseif($amount=="200"){
$array = ['0','90','100','85','50','200','105','100','60','200','0','55','0','120','0','80','0','90','0','60'];
}elseif($amount=="400"){
$array = ['0','200','300','350','200','400','505','800','250','500','0','550','0','100','0','800','0','220','0','500'];
}elseif($amount=="800"){
$array = ['0','600','700','750','1600','1000','505','0','1000','800','0','600','0','500','0','750','0','450','0','700'];
}elseif($amount=="1000"){
$array = ['0','1000','900','1200','1600','1000','2000','0','900','800','0','900','0','1200','0','800','0','450','250','700'];
}
$win = $array[array_rand($array)];
sms($chat_id,"<b>🎟 LOTORIYA - olindi.</b>

<b>🎟 LOTORIYADAN $win ₽ yutib oldingiz va ushbu pullar balansingizga qo'shildi!</b>",$game);
$new_balance=($balance-$amount)+$win;
mysqli_query($connect, "UPDATE users SET balance = '$new_balance' WHERE id =$chat_id");
}else{
accl($qid,"⚠️ Hisobingizda yitarli mablag' mavjud emas! ",1);
}
}

if(mb_stripos($data,"darts-")!==false){
$amount = explode("-",$data)[1];
if($balance >= $amount){
del();
$value = bot('senddice',['chat_id'=>$chat_id,'emoji'=>"🎯"])->result->dice->value;
if($value=="1"){
$percent="0";
$tip="Tegmadi";
}elseif($value=="2"){
$percent="0.25";
$tip="1ga urildi";
}elseif($value=="3"){
$percent="0.5";
$tip="2ga urildi";
}elseif($value=="4"){
$percent="1";
$tip="3ga urildi";
}elseif($value=="5"){
$percent="1.5";
$tip="Nishonga chetiga tegdi";
}elseif($value=="6"){
$percent="2";
$tip="Nishonga tegdi";
}
$win = $amount * $percent;
$new_balance = ($balance-$amount)+$win;
mysqli_query($connect, "UPDATE users SET balance = '$new_balance' WHERE id = $chat_id");
sleep(1.5);
sms($chat_id,"<b>☑️ Hisobingizdan olindi: $amount ₽
🎁 Sizning yutug'ingiz: $win ₽
📌 Turi: $tip
🧮 Hisoblash: $amount*$percent=$new_balance ₽

🧰 Hisobingiz: $new_balance ₽</b>",$game);
}else{
accl($qid,"⚠️ Hisobingizda yitarli mablag' mavjud emas! ",1);
}
}

if(mb_stripos($data,"domino-")!==false){
$amount = explode("-",$data)[1];
if($balance >= $amount){
del();
$value = bot('senddice',['chat_id'=>$chat_id,'emoji'=>"🎲"])->result->dice->value;
if($value=="1"){
$percent="0";
}elseif($value=="2"){
$percent="0.25";
}elseif($value=="3"){
$percent="0.5";
}elseif($value=="4"){
$percent="1";
}elseif($value=="5"){
$percent="1.5";
}elseif($value=="6"){
$percent="2";
}
$win = $amount * $percent;
$new_balance = ($balance-$amount)+$win;
mysqli_query($connect, "UPDATE users SET balance = '$new_balance' WHERE id = $chat_id");
sleep(1.5);
sms($chat_id,"<b>☑️ Hisobingizdan olindi: $amount ₽
🎁 Sizning yutug'ingiz: $win ₽
📌 Turi: $value tushdi
🧮 Hisoblash: $amount*$percent=$new_balance ₽

🧰 Hisobingiz: $new_balance ₽</b>",$game);
}else{
accl($qid,"⚠️ Hisobingizda yitarli mablag' mavjud emas! ",1);
}
}

if(mb_stripos($data,"basketball-")!==false){
$amount = explode("-",$data)[1];
if($balance >= $amount){
del();
$value = bot('senddice',['chat_id'=>$chat_id,'emoji'=>"🏀"])->result->dice->value;
if($value >= 4 and $value <= 6){
$percent="2";
$tip = "Savatga tushdi";
}else{
$percent="0";
$tip = "Savatga tushmadi";
}
$win = $amount * $percent;
$new_balance = ($balance-$amount)+$win;
mysqli_query($connect, "UPDATE users SET balance = '$new_balance' WHERE id = $chat_id");
sleep(1.5);
sms($chat_id,"<b>☑️ Hisobingizdan olindi: $amount ₽
🎁 Sizning yutug'ingiz: $win ₽
📌 Turi: $tip
🧮 Hisoblash: $amount*$percent=$new_balance ₽

🧰 Hisobingiz: $new_balance ₽</b>",$game);
}else{
accl($qid,"⚠️ Hisobingizda yitarli mablag' mavjud emas! ",1);
}
}

if(mb_stripos($data,"bowling-")!==false){
$amount = explode("-",$data)[1];
if($balance >= $amount){
del();
$value = bot('senddice',['chat_id'=>$chat_id,'emoji'=>"🎳"])->result->dice->value;
if($value=="1"){
$percent="0";
}elseif($value=="2"){
$percent="0.25";
}elseif($value=="3"){
$percent="0.5";
}elseif($value=="4"){
$percent="1";
}elseif($value=="5"){
$percent="1.5";
}elseif($value=="6"){
$percent="2";
}
$win = $amount * $percent;
$new_balance = ($balance-$amount)+$win;
mysqli_query($connect, "UPDATE users SET balance = '$new_balance' WHERE id = $chat_id");
sleep(1.5);
sms($chat_id,"<b>☑️ Hisobingizdan olindi: $amount ₽
🎁 Sizning yutug'ingiz: $win ₽
📌 Turi: $value ta yiqildi
🧮 Hisoblash: $amount*$percent=$new_balance ₽

🧰 Hisobingiz: $new_balance ₽</b>",$game);
}else{
accl($qid,"⚠️ Hisobingizda yitarli mablag' mavjud emas! ",1);
}
}

if(mb_stripos($data,"football-")!==false){
$amount = explode("-",$data)[1];
if($balance >= $amount){
del();
$value = bot('senddice',['chat_id'=>$chat_id,'emoji'=>"⚽"])->result->dice->value;
if($value=="1"){
$percent="0";
$tip="Gool emas";
}elseif($value=="2"){
$percent="0.5";
$tip="Gool emas (To'sin)";
}elseif($value=="3"){
$percent="1";
$tip="Gool";
}elseif($value=="4"){
$percent="1.5";
$tip="Gool (To'sin)";
}elseif($value=="5"){
$percent="2";
$tip="Gool (90°)";
}
$win = $amount * $percent;
$new_balance = ($balance-$amount)+$win;
mysqli_query($connect, "UPDATE users SET balance = '$new_balance' WHERE id = $chat_id");
sleep(1.5);
sms($chat_id,"<b>☑️ Hisobingizdan olindi: $amount ₽
🎁 Sizning yutug'ingiz: $win ₽
📌 Turi: $tip
🧮 Hisoblash: $amount*$percent=$new_balance ₽

🧰 Hisobingiz: $new_balance ₽</b>",$game);
}else{
accl($qid,"⚠️ Hisobingizda yitarli mablag' mavjud emas! ",1);
}
}

//<---- @endi_kulmiman ---->//

if($text=="📑 Yordam"){
sms($cid,"<b>❕ Sizga yordam kerakmi ?

☎️ Qo'llab quvvatlash xizmati orqali bot haqidagi istalgan savolingizga javob topishingiz olishingiz mumkin!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"☎️ Qo'llab Quvvatlash",'url'=>"tg://user?id=$admin"]],
[['text'=>"Ko'plab beriladigan savollar ❓",'callback_data'=>"yordam=FAQs"]]
]]));
exit;
}

if(mb_stripos($data,"yordam=")!==false){
$res=explode("=",$data)[1];
if($res=="FAQs"){
$cp=mysqli_query($connect,"SELECT * FROM `FAQs`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"yordam=FAQ=".$a['id'].""];
}
$keys=array_chunk($ad,1);
$jkb=json_encode(['inline_keyboard'=>$keys]);
if(!$c){
accl($qid,"Ko'plab beriladigan savollar mavjud emas!",1);
}else{
edit($chat_id,$message_id,"<b>☑️ Javob olishni istagan savolingizni tanlang !</b>",$jkb);
}
}elseif($res=="FAQ"){
$oi=explode("=",$data)[2];
$cp=mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM FAQs WHERE id = $oi"));
edit($chat_id,$message_id,"<b>".enc('decode',$cp['name'])."\n\n".enc('decode',$cp['content'])."</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"⬅️ Ortga qaytish",'callback_data'=>"yordam=FAQs"]]
]]));
}elseif($res=="exit"){
edit($chat_id,$message_id,"<b>❕ Sizga yordam kerakmi ?

☎️ Qo'llab quvvatlash xizmati orqali bot haqidagi istalgan savolingizga javob topishingiz olishingiz mumkin!</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"☎️ Qo'llab Quvvatlash",'url'=>"tg://user?id=$admin"]],
[['text'=>"Ko'plab beriladigan savollar ❓",'callback_data'=>"yordam=FAQs"]]
]]));
}
}

//<---- @endi_kulmiman ---->//

if($text=="🗄️ Boshqaruv" and $cid==$admin){
sms($cid,"<b>❤️ Adham Aka xush kelibsiz!</b>",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
exit;
}

if($text=="⚙️ Buyurtma sozlamalari"){
sms($cid,"<b><u>BUYURTMA SOZLAMALARI:</u></b>
<i>1. Buyurtma kanal - ".$setting['channel']."
2. Minimal buyurtma - ".$setting['min_order']." ta
3. Obuna narxi - ".$setting['subprice']." ₽
</i>",json_encode([
'inline_keyboard'=>[
[['text'=>"1",'callback_data'=>"editSettings=channel"],['text'=>"2",'callback_data'=>"editSettings=min_order"],['text'=>"3",'callback_data'=>"editSettings=subprice"]],
]]));
exit;
}

if(mb_stripos($data,"editSettings=")!==false){
$id=explode("=",$data)[1];
del();
sms($cid2,"<b>Yangi qiymatini kiriting:</b>",$aort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id=$cid2");
}

if(mb_stripos($step,"editSettings=")!==false){
$type = explode("=",$step)[1];
if($type=="channel"){
if(mb_stripos($text,"@")!==false){
if(getAdmin($text)){
mysqli_query($connect,"UPDATE settings SET channel='$text'");
sms($cid,"<b>✅ Muvoffaqiyatli saqlandi!</b>",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
exit;
}else{
sms($cid,"<b>$text kanalga botni admin qilishingiz zarur!</b>");
exit;
}
}else{
sms($cid,"<b>Kanal nomini yuborishda xatolik!</b>

<i>Na'muna: @username</i>");
exit;
}
}else{
if(is_numeric($text)){
mysqli_query($connect,"UPDATE settings SET `$type`='$text'");
sms($cid,"<b>✅ Muvoffaqiyatli saqlandi!</b>",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
}else{
sms($cid,"<b>🚫 Faqat raqamlardan foydalaning!</b>");
exit;
}
}
}

if($text=="📊 Statistika" and $cid==$admin){
$stat=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM users"));
$banstat=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM users WHERE `status` = 'ban'"));
$orders=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM orders"));
sms($cid,"<b>📊 @$bot statistikasi:</b>

• <b>Foydalanuvchilar:</b> $stat nafar
• <b>Faol foydalanuvchilar:</b> ".($stat-$banstat)." nafar
• <b>Nofaol foydalanuvchilar:</b> $banstat nafar

• <b>Jami buyurtmalar:</b> $orders ta");
exit;
}


$step = $userInfo['step'];
if($text=="✉️ Xabar yuborish" and $cid==$admin){
$result = mysqli_query($connect, "SELECT * FROM `send`"); 
$row = mysqli_fetch_assoc($result);
if(!$row){
sms($cid,"📋 Ushbu bo‘lim orqali botning foydalanuvchilariga xabar(reklama)lar yuborishingiz mumkin.

✅ Xabarni kiriting:

📋 Biror chat(kanal,gurux va boshqalar)dan xabarni buyerga uzatishingiz mumkin.",$aort);
mysqli_query($connect,"UPDATE users SET step = 'send' WHERE id = $cid");
exit;
}else{
sms($cid,"⚠️ Xabar yuborish xozirda davom etmoqda hammaga yuborilishini kuting.");
exit;
}
}

if($step == "send" and $cid==$admin){
$result = mysqli_query($connect, "SELECT * FROM users");
$stat = mysqli_num_rows($result);
$res = mysqli_query($connect,"SELECT * FROM users WHERE user_id = '$stat'");
$row = mysqli_fetch_assoc($res);
$user_id = $row['id'];
$time1 = date('H:i', strtotime('+1 minutes'));
$time2 = date('H:i', strtotime('+2 minutes'));
$time3 = date('H:i', strtotime('+3 minutes'));
$time4 = date('H:i', strtotime('+4 minutes'));
$time5 = date('H:i', strtotime('+5 minutes'));
$tugma = json_encode($update->message->reply_markup);
$reply_markup = base64_encode($tugma);
$c = $connect->query("INSERT INTO `send` (`time1`,`time2`,`time3`,`time4`,`time5`,`start_id`,`stop_id`,`admin_id`,`message_id`,`reply_markup`,`step`) VALUES ('$time1','$time2','$time3','$time4','$time5','0','$user_id','$admin','$mid','$reply_markup','tg')");
if($c === TRUE){
sms($cid,"✅ Xabar matnlari saqlandi 

✅ Xabaringiz $time1 da yuborilish boshlanadi",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id=$cid");
exit;
}else{
sms($cid,"⚠️ Xatolik MySQL:\n".$connect->error);
exit;
}
}

if($text=="👤 Foydalanuvchilar" and $cid==$admin){
sms($cid,"<b>👑 Foydalanuvchi IDsini kiriting:</b>",$aort);
mysqli_query($connect,"UPDATE users SET step='searchUserById' WHERE id=$cid");
exit;
}

if($step=="searchUserById" and $cid==$admin){
if(is_numeric($text)){
$result = mysqli_query($connect,"SELECT * FROM users WHERE user_id = $text");
$row = mysqli_fetch_assoc($result);
if($row){
$user_id = $row['id'];
$orders=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM orders WHERE user_id = $user_id"));
$subcribe=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $user_id"));
$subcribe_taken=mysqli_num_rows(mysqli_query($connect,"SELECT * FROM subcriptions WHERE user_id = $user_id AND `status` = 'taken'"));
if($row['status'] == "ban"){
$tugma = "🔕 Bandan olish";
}else{
$tugma = "🔔 Banlash";
}
sms($cid,"<b>🔎✅ Foydalanuvchi topildi!</b>

<b>🧰 Hisobida: ".$row['balance']." ₽
👣 Doʻstlari: ".$row['referal']." dona
🔕 Umumiy obuna: $subcribe dona
🔔 Faol obuna: ".($subcribe-$subcribe_taken)." dona
🆔 Id raqami:</b> <code>$text</code>",json_encode([
'inline_keyboard'=>[
[['text'=>$tugma,'callback_data'=>"ban-".$row['id']]],
[['text'=>"➕ Hisobiga pul qo'shish",'callback_data'=>"plusMoney-".$row['id']]],
[['text'=>"➖ Hisobiga pul olish",'callback_data'=>"minusMoney-".$row['id']]]
]]));
mysqli_query($connect,"UPDATE users SET step='none' WHERE id=$cid");
exit;
}else{
sms($cid,"<b>🤷🏻‍♂️ Foydalanuvchi mavjud emas!</b>

<i>Yana bir bor urinib ko'ring:</i>");
exit;
}
}else{
sms($cid,"<b>🚫 Faqat raqamlardan foydalanish mumkin!</b>");
exit;
}
}

if(mb_stripos($data,"plusMoney-")!==false){
$id=explode("-",$data)[1];
del();
sms($chat_id,"<b>Hisobiga necha ₽ qo‘shmoqchisiz?</b>",$aort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id=$chat_id");
}

if(mb_stripos($step,"plusMoney-")!==false and $cid==$admin){
$id = explode("-",$step)[1];
if(is_numeric($text)){
sms($id,"<b>Hisobingiz $text ₽ ga to'ldirildi!</b>");
sms($cid,"<b>Foydalanuvchi hisobiga $text ₽ qo'shildi!</b>",$panel);
$rew = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$id"));
$a = $rew['balance'] + $text;
$b = $rew['outing'] + $text;
mysqli_query($connect,"UPDATE users SET balance=$a,outing=$b WHERE id=$id");
if($rew['curator'] != "none"){
$refid = $rew['curator'];
$rew2 = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$refid"));
$rp = ($text / 100) * $setting['cashback'];
$a = $rew2['balance'] + $rp;
mysqli_query($connect,"UPDATE users SET balance=$a WHERE id=$refid");
sms($refid,"💵 <b>Do'stingiz hisobini to'ldirganligi uchun sizga $cashback% cashback berildi!</b>");
}
mysqli_query($connect,"UPDATE users SET step='none' WHERE id=$cid");
exit();
}else{
sms($cid,"<b>🚫 Faqat raqamlardan foydalanish mumkin!</b>");
exit;
}
}

if(mb_stripos($data,"minusMoney-")!==false){
$id=explode("-",$data)[1];
del();
sms($chat_id,"<b>Hisobiga necha ₽ qo‘shmoqchisiz?</b>",$aort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id=$chat_id");
}

if(mb_stripos($step,"minusMoney-")!==false and $cid==$admin){
$id = explode("-",$step)[1];
if(is_numeric($text)){
sms($id,"<b>Hisobingizdan $text ₽ olib tashlandi!</b>");
sms($cid,"<b>Foydalanuvchi hisobidan $text ₽ olib tashlandi!</b>",$panel);
$rew = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$id"));
$a = $rew['balance'] - $text;
$b = $rew['outing'] - $text;
mysqli_query($connect,"UPDATE users SET balance=$a,outing=$b WHERE id=$id");
mysqli_query($connect,"UPDATE users SET step='none' WHERE id=$cid");
exit();
}else{
sms($cid,"<b>🚫 Faqat raqamlardan foydalanish mumkin!</b>");
exit;
}
}

if(mb_stripos($data,"ban-")!==false){
$id = explode("-",$data)[1];
$ban = mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$id"))['status'];
if($admin != $id){
if($ban == "ban"){
$text = "Foydalanuvchi ($id) bandan olindi!";
mysqli_query($connect,"UPDATE users SET `status` = 'unban' WHERE id = $id");
$tugma = "🔔 Banlash";
}else{
$text = "Foydalanuvchi ($id) banlandi!";
mysqli_query($connect,"UPDATE users SET `status` = 'ban' WHERE id = $id");
$tugma = "🔕 Bandan olish";
}
accl($qid,$text,1);
bot('editMessageReplyMarkup',[
'chat_id'=>$cid2,
'message_id'=>$mid2,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>$tugma,'callback_data'=>"ban-$id"]],
[['text'=>"➕ Hisobiga pul qo'shish",'callback_data'=>"plusMoney-$id"]],
[['text'=>"➖ Hisobiga pul olish",'callback_data'=>"minusMoney-$id"]]
]
])
]);
}else{
accl($qid,"Asosiy adminlarni blocklash mumkin emas!",1);
}
}


if($text=="💬 Kanallar" and $cid==$admin){
$cp=mysqli_query($connect,"SELECT * FROM `channels`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".$a['user']."",'callback_data'=>"kanal=".$a['id']."=".$a['user']];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"➕",'callback_data'=>"add-channel"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
sms($cid,"<b>Kerakli kanalni tanlang:</b>",$jkb);
exit;
}

if($data=="channel-settings"){
$cp=mysqli_query($connect,"SELECT * FROM `channels`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".$a['user']."",'callback_data'=>"kanal=".$a['id']."=".$a['user']];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"➕",'callback_data'=>"add-channel"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
edit($chat_id,$message_id,"<b>Kerakli kanalni tanlang:</b>",$jkb);
}

if(mb_stripos($data,"kanal=")!==false){
$kanal_id=explode("=",$data)[1];
$user=explode("=",$data)[2];
edit($chat_id,$message_id,"<b>Rostan ham $user'ni o'chirmoqchimisiz ❓</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"✅ O‘chirish",'callback_data'=>"kanaldel=$kanal_id"]],
[['text'=>"🔙 Orqaga",'callback_data'=>"channel-settings"]]
]]));
}

if(mb_stripos($data,"kanaldel=")!==false){
$kanal_id=explode("=",$data)[1];
mysqli_query($connect,"DELETE FROM `channels` WHERE id = $kanal_id");
accl($qid,"✅ Kanal o‘chirildi.",1);
$cp=mysqli_query($connect,"SELECT * FROM `channels`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".$a['user']."",'callback_data'=>"kanal=".$a['id']."=".$a['user']];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"➕",'callback_data'=>"add-channel"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
edit($chat_id,$message_id,"<b>Kerakli kanalni tanlang:</b>",$jkb);
}

if($data=="add-channel" and $chat_id==$admin){
del();
sms($chat_id,"<b>Kanalingiz nomini kiriting:</b>

<i>Na'muna: @username</i>",$aort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id = $chat_id");
}

if($step=="add-channel" and $cid==$admin){
$result = mysqli_query($connect,"SELECT * FROM `channels` WHERE `user` = '$text'");
$row = mysqli_fetch_assoc($result);
if(!$row){
if(getAdmin($text)){
mysqli_query($connect,"INSERT INTO channels(user) VALUES ('$text')");
sms($cid,"<b>✅ Kanal majburiy obuna sifatida qo‘shildi!</b>",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $chat_id");
exit;
}else{
sms($cid,"<b>$text kanalga botni admin qilishingiz zarur!</b>");
exit;
}
}else{
sms($cid,"<b>Ushbu nom bilan oldin ham kanal qo‘shilgan!</b>");
exit;
}
}


if($text=="🏦 To'lovlar" and $cid==$admin){
$cp=mysqli_query($connect,"SELECT * FROM `tolov`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"tolovInfo=".$a['id']];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"➕",'callback_data'=>"tolov-channel"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
sms($cid,"<b>Kerakli to‘lov tizimini tanlang:</b>",$jkb);
exit;
}

if($data=="tolov-settings"){
$cp=mysqli_query($connect,"SELECT * FROM `tolov`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"tolovInfo=".$a['id']];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"➕",'callback_data'=>"tolov-channel"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
edit($chat_id,$message_id,"<b>Kerakli to‘lov tizimini tanlang:</b>",$jkb);
}

if(mb_stripos($data,"tolovInfo=")!==false){
$tolov_id=explode("=",$data)[1];
$cp=mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM `tolov` WHERE id = $tolov_id"));
edit($chat_id,$message_id,"<b>Rostan ham ".enc('decode',$cp['name'])."ni o'chirmoqchimisiz ❓</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"✅ O‘chirish",'callback_data'=>"tolovdel=$kanal_id"]],
[['text'=>"🔙 Orqaga",'callback_data'=>"tolov-settings"]]
]]));
}

if(mb_stripos($data,"tolovdel=")!==false){
$tolov_id=explode("=",$data)[1];
mysqli_query($connect,"DELETE FROM `tolov` WHERE id = $tolov_id");
accl($qid,"✅ To‘lov tizimi o‘chirildi.",1);
$cp=mysqli_query($connect,"SELECT * FROM `tolov`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"tolovInfo=".$a['id']];
}
$keys=array_chunk($ad,2);
$keys[]=[['text'=>"➕",'callback_data'=>"tolov-channel"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
edit($chat_id,$message_id,"<b>Kerakli kanalni tanlang:</b>",$jkb);
}

if($data=="tolov-channel" and $chat_id==$admin){
del();
sms($chat_id,"<b>To‘lov tizimi nomini kiriting:</b>

<i>Na'muna: Humo</i>",$aort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id = $chat_id");
}

if($step=="tolov-channel" and $cid==$admin){
if(isset($text)){
put("user/$cid.name",$text);
sms($cid,"<b>💳 Karta(hamyon) raqamini kiriting:</b>");
mysqli_query($connect,"UPDATE users SET step='$step-card' WHERE id = $cid");
exit;
}
}

if($step=="tolov-channel-card" and $cid==$admin){
if(isset($text)){
$nom = enc('encode',get("user/$cid.name"));
mysqli_query($connect,"INSERT INTO tolov(`name`,`card`) VALUES ('$nom','$text')");
sms($cid,"<b>✅ To‘lov tizimi qo‘shildi!</b>",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
unlink("user/$cid.name");
exit;
}
}

$promo = "Xs_Buyurtma";
$valyuta = "₱";
$step = get("user/$cid.step");
$stepc = get("user/$cid2.step");


if($text == "🎟 Promokod" and $cid==$admin){
if($promo != null){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Promokod uchun nom yuboring:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$ort,
	]);
	put("user/$cid.step",'pro');
	exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Promokod yuboriladigan kanal ulanmagan!</b>",
'parse_mode'=>'html',
]);
exit();
}
}

if($step == "pro"){		
			if(isset($text)){
	put("user/kod.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Qabul qilindi.</b>

<i>Endi esa, promokod qiymatini yuboring:</i>",
	'parse_mode'=>'html',
	]);
	put("user/$cid.step",'Next_Promo');
	exit();
}
}


if($step == "Next_Promo"){		
if(is_numeric($text)=="true"){
	put("user/money.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Tayyor. Promokod @$promo kanaliga yuborildi.</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel,
	]);
$kod = file_get_contents("user/kod.txt");
$usage_count = file_get_contents("user/promo_usage.txt");
$max_user = 5; 
$msg = bot('SendMessage',[
	'chat_id'=>"@".$promo."",
	'text'=>"🆕 <b>Yangi promokod!\n
🎟️ — <code>$kod</code>
💰 — $text $valyuta
👤 Foydalanuvchilar: <u>$usage_count/$max_user</u> ta</b>",
'parse_mode'=>'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"🤖 $bot",'url'=>"https://t.me/$bot"]]
]
])
])->result->message_id;
put("user/mid.txt",$msg);
unlink("user/$cid.step");
exit();
}else{
bot('SendMessage',[
'chat_id'=>$cid,
'text'=>"<b>Faqat raqamlardan foydalaning!</b>",
'parse_mode'=>'html',
]);
exit();
}
}


if ($text == "🎫 Promokod") {
    bot('SendMessage', [
        'chat_id' => $cid,
        'text' => "<b>📝 Promokodni kiriting:</b>",
        'parse_mode' => 'html',
        'reply_markup' => $ort,
    ]);
    put("user/$cid.step", 'Adham');
    exit();
}

if ($step == "Adham") {
    $kod = file_get_contents("user/kod.txt");
    $money = file_get_contents("user/money.txt");
    $post = file_get_contents("user/mid.txt");
    $max_user = 5;
    $usage_file = "user/promo_usage.txt";
    $user_usage_file = "user/used_$cid.txt";
    if (!file_exists($usage_file)) {
        file_put_contents($usage_file, "0");
    }
$usage_count = file_get_contents($usage_file);    
    if (file_exists($user_usage_file)) {
        bot('SendMessage', [
            'chat_id' => $cid,
            'text' => "<b>⚠️ Siz bu promokoddan allaqachon foydalangansiz!</b>",
            'parse_mode' => 'html',
        ]);
        unlink("user/$cid.step");
        exit();
    }
if ($text == $kod) {
        if ($usage_count < $max_user) {
            $qoshildi = $balance + $money;
            mysqli_query($connect, "UPDATE users SET balance = '$qoshildi' WHERE id = $cid");            
            file_put_contents($user_usage_file, "used");            
            $usage_count++;
            file_put_contents($usage_file, $usage_count);
bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "✅ <b>Promokodni to'g'ri yubordingiz va hisobingizga $money $valyuta qo'shildi!</b>",
                'parse_mode' => 'html',
                'reply_markup' => $menyu,
            ]);           
            bot('editMessageText', [
                'chat_id' => "@" . $promo . "",
                'message_id' => $post,
                'text' => "<b>🚀 Promokod ishlatilmoqda!\n
🎟️ Kod — <code>$kod</code>
💰 Miqdori — $money $valyuta\n
👥 Foydalanuvchilar — <u>$usage_count/$max_user</u> ta</b>",
                'disable_web_page_preview' => true,
                'parse_mode' => 'html',
                'reply_markup' => json_encode([
                    'inline_keyboard' => [
                        [['text' => "🤖 $bot", 'url' => "https://t.me/$bot"]],
                    ]
                ]),
            ]);
            
            if ($usage_count >= $max_user) {
                unlink("user/money.txt");
                unlink("user/kod.txt");
                unlink($usage_file);
                unlink($user_usage_file);
            }

            unlink("user/$cid.step");
            exit();
        } else {
            bot('SendMessage', [
                'chat_id' => $cid,
                'text' => "<b>❌ Ushbu promokod allaqachon $max_user ta odam tomonidan ishlatildi!</b>",
                'parse_mode' => 'html',
            ]);
            unlink("user/$cid.step");
            exit();
        }
    } else {
        bot('SendMessage', [
            'chat_id' => $cid,
            'text' => "<b>🙁 Qabul qilinmadi</b>\nQayta urinib ko'ring:",
            'parse_mode' => 'html',
        ]);
        exit();
    }
}





if($text=="Savollar ❓" and $cid==$admin){
$cp=mysqli_query($connect,"SELECT * FROM `FAQs`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"FAQInfo=".$a['id']];
}
$keys=array_chunk($ad,1);
$keys[]=[['text'=>"➕",'callback_data'=>"add-FAQS"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
sms($cid,"<b>Kerakli ko'p beriladigan savolni tanlang:</b>",$jkb);
exit;
}

if($data=="FAQS-settings"){
$cp=mysqli_query($connect,"SELECT * FROM `FAQs`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"FAQInfo=".$a['id']];
}
$keys=array_chunk($ad,1);
$keys[]=[['text'=>"➕",'callback_data'=>"add-FAQS"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
edit($chat_id,$message_id,"<b>Kerakli ko'p beriladigan savolni tanlang:</b>",$jkb);
}

if(mb_stripos($data,"FAQInfo=")!==false){
$tolov_id=explode("=",$data)[1];
$cp=mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM `FAQs` WHERE id = $tolov_id"));
edit($chat_id,$message_id,"<b>Rostan ham ".enc('decode',$cp['name'])."ni o'chirmoqchimisiz ❓</b>",json_encode([
'inline_keyboard'=>[
[['text'=>"✅ O‘chirish",'callback_data'=>"FAQdel=$tolov_id"]],
[['text'=>"🔙 Orqaga",'callback_data'=>"FAQS-settings"]]
]]));
}

if(mb_stripos($data,"FAQdel=")!==false){
$faqs_id=explode("=",$data)[1];
mysqli_query($connect,"DELETE FROM `FAQs` WHERE id = $faqs_id");
accl($qid,"✅ Ko'p beriladigan savol o‘chirildi.",1);
$cp=mysqli_query($connect,"SELECT * FROM `FAQs`");
$c=mysqli_num_rows($cp);
while($a=mysqli_fetch_assoc($cp)){
$ad[]=['text'=>"".enc('decode',$a['name'])."",'callback_data'=>"FAQInfo=".$a['id']];
}
$keys=array_chunk($ad,1);
$keys[]=[['text'=>"➕",'callback_data'=>"add-FAQS"]];
$jkb=json_encode(['inline_keyboard'=>$keys]);
edit($chat_id,$message_id,"<b>Kerakli ko'p beriladigan savolni tanlang:</b>",$jkb);
}

if($data=="add-FAQS" and $chat_id==$admin){
del();
sms($chat_id,"<b>Savolni bu yerga kiriting:</b>",$aort);
mysqli_query($connect,"UPDATE users SET step='$data' WHERE id = $chat_id");
}

if($step=="add-FAQS" and $cid==$admin){
if(isset($text)){
put("user/$cid.name",$text);
sms($cid,"<b>✅ Qabul qilindi! Javobni kiriting:</b>");
mysqli_query($connect,"UPDATE users SET step='$step-answer' WHERE id = $cid");
exit;
}
}

if($step=="add-FAQS-answer" and $cid==$admin){
if(isset($text)){
$nom = enc('encode',get("user/$cid.name"));
$text = enc('encode',$text);
mysqli_query($connect,"INSERT INTO FAQs(`name`,`content`) VALUES ('$nom','$text')");
sms($cid,"<b>✅ Ko'p beriladigan savol qo‘shildi!</b>",$panel);
mysqli_query($connect,"UPDATE users SET step='none' WHERE id = $cid");
unlink("user/$cid.name");
exit;
}
}

$hsoat = date('H:i');
mkdir("bonus");
mkdir("bonus/bonus");
if(file_get_contents("set/bonusmin.txt")){
	}else{
		if(file_put_contents("set/bonusmin.txt","2"));
}
if(file_get_contents("set/bonusmax.txt")){
	}else{
		if(file_put_contents("set/bonusmax.txt","10"));
}
if(file_get_contents("set/bonusstatus.txt")){
	}else{
		if(file_put_contents("set/bonusstatus.txt","❌"));
}
if(file_get_contents("set/oraliqvaqt.txt")){
	}else{
		if(file_put_contents("set/oraliqvaqt.txt","1"));
}
if(file_get_contents("set/bonusoladi.txt")){
	}else{
		if(file_put_contents("set/bonusoladi.txt","20"));
}
if(file_get_contents("set/bonusmiqdor.txt")){
	}else{
		if(file_put_contents("set/bonusmiqdor.txt","100"));
}

$post1 = file_get_contents("user/mesid.txt");
$bonusmiqdor = file_get_contents("set/bonusmiqdor.txt");
$bonusmin = file_get_contents("set/bonusmin.txt");
$bonusmax = file_get_contents("set/bonusmax.txt");
$bonusoladi = file_get_contents("set/bonusoladi.txt");
$bonustime = file_get_contents("set/bonustime.txt");
$bonusvaqti = file_get_contents("set/oraliqvaqt.txt");
$bonusstatus = file_get_contents("set/bonusstatus.txt");

if($text == "🎯 Oʻyinlar" and $cid==$admin){
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>🎲 O'yin sozlamalar bo'limidasiz.
	
1. Bonus oladi: $bonusoladi nafar
2. Minimal yutuq miqdori: $bonusmin $valyuta
3. Maksimal yutuq miqdori: $bonusmax $valyuta
4. O'yin holati: $bonusstatus

Hozirgi soat: $hsoat
Navbatdagi o'yin $bonustime</b>",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"👥 Oladiganlar",'callback_data'=>"oladib"]],
[['text'=>"🔻 Min.",'callback_data'=>"minbonus"],['text'=>"🔺 Max.",'callback_data'=>"maxbonus"]],
[['text'=>"⏳ Keyingi o'yin soati",'callback_data'=>"bonustime"]],
[['text'=>"✅ Holatni o'zgartish",'callback_data'=>"bonusholat"]]
] 
])
]);
exit();
}

if ($data == "minbonus") {
    bot('deleteMessage', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
    ]);
    bot('SendMessage', [
        'chat_id' => $cid2,
        'text' => "📝 <b>Yangi qiymatni yuboring:</b>",
        'parse_mode' => 'html',
        'reply_markup' => $aort,
    ]);  
    put("user/$cid2.step",'bonusmin');
    exit();
}

if ($step == "bonusmin" && $cid == $admin) {
    if (isset($text)) {
        put("set/bonusmin.txt",$text); 
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "<b>Muvaffaqiyatli o'zgartirildi!</b>",
            'parse_mode' => 'html',
            'reply_markup' => $panel,
        ]);             
        exit;
    }
}

if ($data == "oladib") {
    bot('deleteMessage', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
    ]);
    bot('SendMessage', [
        'chat_id' => $cid2,
        'text' => "📝 <b>Yangi qiymatni yuboring:</b>",
        'parse_mode' => 'html',
        'reply_markup' => $aort,
    ]);  
    put("user/$cid2.step",'oladib');
    exit();
}

if ($step == "oladib" && $cid == $admin) {
    if (isset($text)) {
        put("set/bonusoladi.txt",$text); 
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "<b>Muvaffaqiyatli o'zgartirildi!</b>",
            'parse_mode' => 'html',
            'reply_markup' => $panel,
        ]);             
        exit;
    }
}

if ($data == "maxbonus") {
    bot('deleteMessage', [
        'chat_id' => $cid2,
        'message_id' => $mid2,
    ]);
    bot('SendMessage', [
        'chat_id' => $cid2,
        'text' => "📝 <b>Yangi qiymatni yuboring:</b>",
        'parse_mode' => 'html',
        'reply_markup' => $aort,
    ]);  
    put("user/$cid2.step",'maxbonus');
    exit();
}

if ($step == "maxbonus" && $cid == $admin) {
    if (isset($text)) {
        put("set/bonusmax.txt",$text); 
        bot('sendMessage', [
            'chat_id' => $cid,
            'text' => "<b>Muvaffaqiyatli o'zgartirildi!</b>",
            'parse_mode' => 'html',
            'reply_markup' => $panel,
        ]);             
        exit;
    }
}

if($data == "bonustime"){
	bot('deleteMessage',[
	'chat_id'=>$cid2,
	'message_id'=>$mid2,
	]);
	bot('SendMessage',[
	'chat_id'=>$cid2,
	  'text'=>"📝 <b>Yangi qiymatni yuboring:</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$aort,
	]);
	put("user/$cid2.step",'bonustime');
	exit();
}

if($step == "bonustime" && $cid == $admin){	
if (isset($text)) {		
	put("set/bonustime.txt",$text);
	bot('SendMessage',[
	'chat_id'=>$cid,
	'text'=>"<b>Muvaffaqiyatli o'zgartirildi!</b>",
	'parse_mode'=>'html',
	'reply_markup'=>$panel,
	]);
	exit;
}
}


if($data == "bonusholat"){
	bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
	'text'=>"<b>Hozirgi holat:</b> $bonusstatus",
	'parse_mode'=>'html',
	'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"✅",'callback_data'=>"statusbonus-✅"],['text'=>"❌",'callback_data'=>"statusbonus-❌"]],
[['text'=>"Yopish",'callback_data'=>"result"]]
]
])
]);
exit();
}

if(mb_stripos($data, "statusbonus-")!==false){
$ex = explode("-",$data);
$bonusstatus = $ex[1];
put("set/bonusstatus.txt",$bonusstatus);
     bot('editMessageText',[
        'chat_id'=>$cid2,
       'message_id'=>$mid2,
       	'text'=>"<b>Hozirgi holat:</b> $bonusstatus",
	'parse_mode'=>'html',
        'reply_markup'=>json_encode([
	'inline_keyboard'=>[
[['text'=>"✅",'callback_data'=>"statusbonus-✅"],['text'=>"❌",'callback_data'=>"statusbonus-❌"]],
[['text'=>"Yopish",'callback_data'=>"result"]]
]
])
]);
}

$kbonus = "@Xs_Obunachi";
mkdir("bonus/fayl");
if ($hsoat == $bonustime) {
    $status = @file_get_contents("set/bonusstatus.txt");
    if ($status == "✅") {
        $soat = date('H:i', strtotime('+1 hour'));
        if (!file_exists("set/bonustime.txt")) {
            file_put_contents("set/bonustime.txt", "");
        }
        file_put_contents("set/bonustime.txt", $soat);
bot('deleteMessage', [
            'chat_id' => $kbonus,
            'message_id' => $post1,
        ]);
$mes = bot('sendMessage', [
            'chat_id' => $kbonus,
            'text' => "<b>🚀 O‘yin boshlandi!\n\n⏩ Bonus olgan foydalanuvchilar: 0/$bonusoladi ta\n💰 Berilgan so'm miqdori: 0 $valyuta </b>",
            'parse_mode' => "html",
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [['text'=>"🎰 Bonus olish",'callback_data'=>"ybonus"]],
                ]
            ])
        ])->result->message_id;
 if (!file_exists("user/mesid.txt")) {
            file_put_contents("user/mesid.txt", "");
        }
        file_put_contents("user/mesid.txt", $mes);

        if (!file_exists("bonus/bonus/member.txt")) {
            file_put_contents("bonus/bonus/member.txt", "");
        }
        file_put_contents("bonus/bonus/member.txt", $bonusoladi);

        if (!file_exists("bonus/bonus/olindi.txt")) {
            file_put_contents("bonus/bonus/olindi.txt", "");
        }
        file_put_contents("bonus/bonus/olindi.txt", "");

        if (!file_exists("bonus/bonus/yutuq.txt")) {
            file_put_contents("bonus/bonus/yutuq.txt", "");
        }
        file_put_contents("bonus/bonus/yutuq.txt", "");
    }
}

if ($data == "ybonus") {
    $pulingiz = rand($bonusmin, $bonusmax);
    $s = file_get_contents("bonus/bonus/yutuq.txt");
    $so = file_get_contents("bonus/bonus/olindi.txt");
    $o = file_get_contents("bonus/bonus/member.txt");
    $cc = file_get_contents("bonus/bonus/yutuq.txt");
$c = substr_count($cc, "\n");
    if ($c == $o) {
        bot('deleteMessage', [
            'chat_id' => $kbonus,
            'message_id' => $post1,
        ]);
$mes = bot('sendMessage', [
            'chat_id' => $kbonus,
            'text' => "<b>🚫 Oʻyin tugadi!\n\n🎁 Yutib olingan pullar: $so $valyuta\n👥 Oʻyinda qatnashganlar: $o/$c ta\n🤖 Bizning bot: @$bot</b>",
            'parse_mode' => 'html',
        ])->result->message_id;
sleep(10);
        file_put_contents("user/mesid.txt", $mes);
        deleteFolder("bonus/fayl");
        deleteFolder("bonus/bonus");
    } else {
        if (mb_stripos($s, $cid2) !== false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $qid,
                'text' => "⛔ Bu o‘yinda ishtirok etgansiz!",
                'show_alert' => true,
            ]);
        } else {
            $yt = file_get_contents("bonus/fayl/$cid2.code");
            if ($yt) {
                $frid = $update->callback_query->from->id;
                $os = file_get_contents("bonus/bonus/olindi.txt");
file_put_contents("bonus/bonus/olindi.txt", $os + $pulingiz);
$olindi = file_get_contents("bonus/bonus/olindi.txt");
$p = $userInfo['balance'];
                $bonus = $p + $pulingiz;
                mysqli_query($connect, "UPDATE users SET balance = '$bonus' WHERE id = $cid2");
$yutuq = file_get_contents("bonus/bonus/yutuq.txt");
                file_put_contents("bonus/bonus/yutuq.txt", $yutuq . "\n" . $frid);
$yutuq = substr_count(file_get_contents("bonus/bonus/yutuq.txt"), "\n");
                $berilgan = file_get_contents("bonus/bonus/member.txt");
bot('answerCallbackQuery', [
                    'callback_query_id' => $qid,
                    'text' => "💰 Sizga $pulingiz $valyuta taqdim etildi!",
                    'show_alert' => true,
                ]);
bot('editMessageText', [
                    'chat_id' => $kbonus,
                    'message_id' => $post1,
                    'text' => "<b>🚀 Yutuqli O‘yin boshlandi!\n\n⏩ Bonus olgan foydalanuvchilar: $yutuq/$berilgan ta\n💰 Berilgan so'm miqdori: $olindi $valyuta </b>",
                    'parse_mode' => "html",
                    'reply_markup' => json_encode([
                        'inline_keyboard' => [
                            [['text'=>"🎰 Bonus olish",'callback_data'=>"ybonus"]],
                        ]
                    ])
                ]);
                exit();
            }
        }
    }
}






//<---- @endi_kulmiman ---->//

$result = mysqli_query($connect, "SELECT * FROM `send`"); 
$row = mysqli_fetch_assoc($result);
$sendstep = $row['step'];
if($_GET['update']=="send" and $sendstep=="tg"){
$row1 = $row['time1'];
$row2 = $row['time2'];
$row3 = $row['time3'];
$row4 = $row['time4'];
$row5 = $row['time5'];
$start_id = $row['start_id'];
$stop_id = $row['stop_id'];
$admin_id = $row['admin_id'];
$mied = $row['message_id'];
$tugma = $row['reply_markup'];
if($tugma == "bnVsbA=="){
$reply_markup = "";
}else{
$reply_markup = base64_decode($tugma);
}
$time1 = date('H:i', strtotime('+1 minutes'));
$time2 = date('H:i', strtotime('+2 minutes'));
$time3 = date('H:i', strtotime('+3 minutes'));
$time4 = date('H:i', strtotime('+4 minutes'));
$time5 = date('H:i', strtotime('+5 minutes'));
$limit = 150;

if($time == $row1 or $time == $row2 or $time == $row3 or $time == $row4 or $time == $row5){
$sql = "SELECT * FROM `users` LIMIT $start_id,$limit";
$res = mysqli_query($connect,$sql);
while($a = mysqli_fetch_assoc($res)){
$id = $a['id'];
if($id == $stop_id){

bot('forwardMessage',[
'chat_id'=>$id,
'from_chat_id'=>$admin_id,
'message_id'=>$mied,
'disable_web_page_preview'=>true,
'reply_markup'=>$reply_markup
]);

bot('sendMessage',[
'chat_id'=>$admin_id,
'text'=>"<b>✅ ️Xabar barcha bot foydalanuvchilariga yuborildi!</b>",
'parse_mode'=>'html'
]);
mysqli_query($connect, "DELETE FROM `send`");
exit;
}else{
	
bot('forwardMessage',[
'chat_id'=>$id,
'from_chat_id'=>$admin_id,
'message_id'=>$mied,
'disable_web_page_preview'=>true,
'reply_markup'=>$reply_markup
]);
}
}
mysqli_query($connect, "UPDATE `send` SET `time1` = '$time1'");
mysqli_query($connect, "UPDATE `send` SET `time2` = '$time2'");
mysqli_query($connect, "UPDATE `send` SET `time3` = '$time3'");
mysqli_query($connect, "UPDATE `send` SET `time4` = '$time4'");
mysqli_query($connect, "UPDATE `send` SET `time5` = '$time5'");
$get_id = $start_id + $limit;
mysqli_query($connect, "UPDATE `send` SET `start_id` = '$get_id'");

}
echo json_encode(["status"=>true,"cron"=>"Sending message"]);
}

if($_GET['update']=="dailybonus"){
$rew = mysqli_query($connect,"SELECT * FROM `daily_bonus`");
while($a = mysqli_fetch_assoc($rew)){
$user_id = $a['user_id'];
if($a['date'] != $sana){
mysqli_query($connect,"DELETE FROM daily_bonus WHERE user_id = $user_id");
}
}
echo json_encode(['cron'=>true,'message'=>"Success daily bonus"]);
}

if($_GET['update']=="penalty"){
$result = mysqli_query($connect,"SELECT * FROM subcriptions WHERE `status` = 'taken'");
while($row = mysqli_fetch_assoc($result)){
$subciption_id = $row['id'];
$user_id = $row['user_id'];
$order_id = $row['order_id'];
$status = $row['status'];
$create_date = $row['create_date'];
$current_timestamp = time();

$rew = mysqli_fetch_assoc(mysqli_query($connect,"SELECT * FROM orders WHERE id = $order_id"));

if(($current_timestamp - $create_date) < 1296000){
$checkBot=json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$rew['link']."&user_id=".$idbot));
$joinBot=$checkBot->result->status;
if($joinBot=="administrator"){
$ali=json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$rew['link']."&user_id=".$user_id));
$khaydarov=$ali->result->status;
if($khaydarov!='member' && $khaydarov!='creator' && $khaydarov!='administrator'){
$user=mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$user_id"));
$userInfo = mysqli_fetch_assoc($user);
$new_balance=$userInfo['balance'] - $setting['penalty'];
mysqli_query($connect,"UPDATE users SET balance=$new_balance WHERE id=$user_id");
sms($user_id,"⛔️ <b>Diqqat, siz ".$rew['link']."'ni tark etganingiz uchun -".$setting['penalty']." ₽ olib tashlandi!</b>");
$adm=mysqli_fetch_assoc(mysqli_query($connect,"SELECT*FROM users WHERE id=$user_id"));
$new_balance=$userInfo['balance'] + ($setting['subprice']/2);
mysqli_query($connect,"UPDATE users SET balance=$new_balance WHERE id=$user_id");
$getinfo=bot('getChat',['chat_id'=>$user_id])->result->first_name;
sms($rew['user_id'],"<b>☑️ Sizning buyurtmangizga obuna bo'lgan odam tark etganligi sababli ".($setting['subprice']/2)." ₽ qaytarildi! 
👣 Havola: ".$rew['link']."
♻️ Tark etdi:</b> <a href='tg://user?id=$user_id'>$getinfo</a>");
mysqli_query($connect,"DELETE FROM subcriptions WHERE id = $subciption_id");
}else continue;
}else{
mysqli_query($connect,"DELETE FROM orders WHERE id = $order_id");
mysqli_query($connect,"UPDATE subcriptions SET `status` = 'revoked' WHERE id = $subciption_id");
bot('sendMessage',[
'chat_id'=>$rew['user_id'],
'text'=>"<b>🚫 Buyurtmangiz bekor qilindi!

📡 Kanalingiz: ".$rew['link']."

Sababi:</b> Bot kanaldan adminlikdan olindi.",
'parse_mode'=>"html"
]);
}
}
}
echo json_encode(['ok'=>true,'cron'=>"Checking penalty"]);
}


if(isset($message)){
adduser($cid);
}