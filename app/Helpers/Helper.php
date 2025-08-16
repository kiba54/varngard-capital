<?php
use App\Models\Etemplate;
use App\Models\Settings;
use Illuminate\Http\Request;
use Twilio\Rest\Client;


if (! function_exists('send_email')) {

    function send_email( $to, $name, $subject, $message)
    {
         $gnl = Settings::first();
		if($gnl->email_notify == 1)
		{
        $temp = Etemplate::first();
        $template = $temp->emessage;
        $from = $temp->esender;
        
		    $to_name = $name;
            $to_email = $to;
            $sub = $subject;
            $data = array('name'=>$to_name, "body" =>$message);
            try{
                Mail::send('emails.mail', $data, function($message1) use ($to_name, $to_email, $sub,$from) {
                $message1->to($to_email, $to_name)->subject($sub);
                $message1->from($from,"Monotradester");
                });
            } catch(\Exception $e){
                // Get error here
                report($e);

                return false;
            }
            
		}
    }
}

if (! function_exists('user_ip')) {
    function user_ip() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
           $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
}


if (! function_exists('send_sms')) {
    function send_sms($recipients, $message)
    {
        $temp = Etemplate::first();
        $account_sid = $temp->twilio_sid;
        $auth_token = $temp->twilio_auth;
        $twilio_number = $temp->twilio_number;
        $client = new Client($account_sid, $auth_token);
        try{
            $client->messages->create($recipients, 
                [
                    'from' => $twilio_number,
                    'body' => $message
                ] );
            }catch (TwilioException $e){

            }catch (Exception $e){
    
            }
    }
}


if (! function_exists('notify'))
{
    function notify( $user, $subject, $message)
    {
        send_email($user->email, $user->name, $subject, $message);
        send_sms($user->mobile, strip_tags($message));
    }
}




if (!function_exists('send_email_verification')) {
    function send_email_verification($to, $name, $subject, $message)
    {
        // $temp = Etemplate::first();
        // $gnl = Settings::first();
        // $template = $temp->emessage;
        // $from = $temp->esender;

        // $headers = "From: $gnl->site_name <$from> \r\n";
        // $headers .= "Reply-To: $gnl->site_name <$from> \r\n";
        // $headers .= "MIME-Version: 1.0\r\n";
        // $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
        
        // $headers .= "Cc: $gnl->site_name <$from>\r\n"; 
        // $headers .= "X-Sender: $gnl->site_name <$from>\r\n";
        // $headers .= 'X-Mailer: PHP/' . phpversion();
        // $headers .= "X-Priority: 1\r\n"; // Urgent message!
        // $headers .= "Return-Path: $from\r\n"; // Return path for errors

        // $mm = str_replace("{{name}}", $name, $template);
        // $message = str_replace("{{message}}", $message, $mm);

        // if (mail($to, $subject, $message, $headers)) {
        //     // echo 'Your message has been sent.';
        // } else {
        //     //echo 'There was a problem sending the email.';
        // }
        
        
        $gnl = Settings::first();
        $temp = Etemplate::first();
        $template = $temp->emessage;
        $from = $temp->esender;
        
		    $to_name = $name;
            $to_email = $to;
            $sub = $subject;
            $data = array('name'=>$to_name, "body" =>$message);
            try{
                Mail::send('emails.mail', $data, function($message1) use ($to_name, $to_email, $sub,$from) {
                $message1->to($to_email, $to_name)->subject($sub);
                $message1->from($from,"Vertexbull");
                });
            } catch(\Exception $e){
                // Get error here
                report($e);

                return false;
            }
        
    }
}


if (!function_exists('send_sms_verification')) {

    function send_sms_verification($to, $message)
    {
        $temp = Etemplate::first();
        $gnl = Settings::first();
        if ($gnl->sms_verification == 1) {
            $sendtext = urlencode($message);
            $appi = $temp->smsapi;
            $appi = str_replace("{{number}}", $to, $appi);
            $appi = str_replace("{{message}}", $sendtext, $appi);
            $result = file_get_contents($appi);
        }
    }
}

if (!function_exists('castrotime')) {

    function castrotime($timestamp)
    {
        $datetime1=new DateTime("now");
        $datetime2=date_create($timestamp);
        $diff=date_diff($datetime1, $datetime2);
        $timemsg='';
        if($diff->y > 0){
            $timemsg = $diff->y * 12 * 30 ;
        }
        else if($diff->m > 0){
            $timemsg = $diff->m *30;
        }
        else if($diff->d > 0){
            $timemsg = $diff->d *1;
        }    
        if($timemsg == "")
            $timemsg = 0;
        else
            $timemsg = $timemsg;
    
        return $timemsg;
    }
}
if (!function_exists('castrotime')) {

    function castrotime($timestamp)
    {
        $datetime1=new DateTime("now");
        $datetime2=date_create($timestamp);
        $diff=date_diff($datetime1, $datetime2);
        $timemsg='';
        if($diff->y > 0){
            $timemsg = $diff->y * 12 * 30 ;
        }
        else if($diff->m > 0){
            $timemsg = $diff->m *30;
        }
        else if($diff->d > 0){
            $timemsg = $diff->d *1;
        }    
        if($timemsg == "")
            $timemsg = 0;
        else
            $timemsg = $timemsg;
    
        return $timemsg;
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($timestamp){
        //$time_now = mktime(date('h')+0,date('i')+30,date('s'));
        $datetime1=new DateTime("now");
        $datetime2=date_create($timestamp);
        $diff=date_diff($datetime1, $datetime2);
        $timemsg='';
        if($diff->y > 0){
            $timemsg = $diff->y .' year'. ($diff->y > 1?"s":'');
    
        }
        else if($diff->m > 0){
            $timemsg = $diff->m . ' month'. ($diff->m > 1?"s":'');
        }
        else if($diff->d > 0){
            $timemsg = $diff->d .' day'. ($diff->d > 1?"s":'');
        }
        else if($diff->h > 0){
            $timemsg = $diff->h .' hour'.($diff->h > 1 ? "s":'');
        }
        else if($diff->i > 0){
            $timemsg = $diff->i .' minute'. ($diff->i > 1?"s":'');
        }
        else if($diff->s > 0){
            $timemsg = $diff->s .' second'. ($diff->s > 1?"s":'');
        }
        if($timemsg == "")
            $timemsg = "Just now";
        else
            $timemsg = $timemsg.' ago';
    
        return $timemsg;
    }
}

if (!function_exists('convertFloat')) {
    function convertFloat($floatAsString)
    {
        $norm = strval(floatval($floatAsString));
    
        if (($e = strrchr($norm, 'E')) === false) {
            return $norm;
        }
    
        return number_format($norm, -intval(substr($e, 1)));
    }
}