<?php
// Server file
class PushNotifications
{

    // (Android)API access key from Google API's Console.
    private static $API_ACCESS_KEY = GOOGLE_PUSH_API_ACCESS_KEY;
    // (iOS) Private key's passphrase.
    private static $passphrase = 'joashp';
    // (Windows Phone 8) The name of our push channel.
    private static $channelName = "joashp";

    // Change the above three vriables as per your app.

    public function __construct()
    {
        // exit('Init function is not allowed');
    }

    // Sends Push notification for Android users
    public function android($data, $reg_id)
    {
        $url = "https://fcm.googleapis.com/fcm/send";

        $headers = array(
            'Authorization: key=' . self::$API_ACCESS_KEY,
            'Content-Type: application/json',
        );

        $notification = array(
            'title' => $data['title'],
            'body' => $data['body'],
            "icon" => "ic_launcher",
            'sound' => 'default',
            'badge' => 1,
            // 'data' => $data,
        );

        $reg_id = array($reg_id);
        // $to_json = json_encode($reg_id);
        $fields = array(
            'registration_ids' => $reg_id,
            'notification' => $notification,
            'data' => $data,
        );

        // echo '<pre>';
        // print_r($fields);die;

        $json_encode = json_encode($fields);
        return $this->useCurl($url, $headers, $json_encode);
    }

    // Sends Push's toast notification for Windows Phone 8 users
    public function WP($data, $uri)
    {
        $delay = 2;
        $msg = "<?xml version=\"1.0\" encoding=\"utf-8\"?>" .
        "<wp:Notification xmlns:wp=\"WPNotification\">" .
        "<wp:Toast>" .
        "<wp:Text1>" . htmlspecialchars($data['title']) . "</wp:Text1>" .
        "<wp:Text2>" . htmlspecialchars($data['body']) . "</wp:Text2>" .
            "</wp:Toast>" .
            "</wp:Notification>";

        $sendedheaders = array(
            'Content-Type: text/xml',
            'Accept: application/*',
            'X-WindowsPhone-Target: toast',
            "X-NotificationClass: $delay",
        );

        $response = $this->useCurl($uri, $sendedheaders, $msg);

        $result = array();
        foreach (explode("\n", $response) as $line) {
            $tab = explode(":", $line, 2);
            if (count($tab) == 2) {
                $result[$tab[0]] = trim($tab[1]);
            }

        }

        return $result;
    }

    // Sends Push notification for iOS users
    public function iOS($data, $devicetoken)
    {

        $deviceToken = $devicetoken;

        $ctx = stream_context_create();
        // ck.pem is your certificate file
        stream_context_set_option($ctx, 'ssl', 'local_cert', 'ck.pem');
        stream_context_set_option($ctx, 'ssl', 'passphrase', self::$passphrase);

        // Open a connection to the APNS server
        $fp = stream_socket_client(
            'ssl://gateway.sandbox.push.apple.com:2195',
            $err,
            $errstr,
            60,
            STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT,
            $ctx
        );

        if (!$fp) {
            exit("Failed to connect: $err $errstr" . PHP_EOL);
        }

        // Create the payload body
        $body['aps'] = array(
            'alert' => array(
                'notification_type' => $data['notification_type'],
                'title' => $data['title'],
                'body' => $data['body'],
                'payload' => $data,
            ),
            'sound' => 'ringtone.mp3',
        );

        // Encode the payload as JSON
        $payload = json_encode($body);

        // Build the binary notification
        $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;

        // Send it to the server
        $result = fwrite($fp, $msg, strlen($msg));

        // Close the connection to the server
        fclose($fp);

        if (!$result) {

            log_message('error', ' IOS PUSH NOTIFIED FAILED --- ' . json_encode($logs));

            // die('Curl failed: ' . curl_error($ch));
        } else {

            log_message('error', 'IOS PUSH NOTIFIED --- ' . json_encode($logs));
        }
    }

    // Curl
    private function useCurl($url, $headers, $fields = null)
    {

        // Open connection
        $ch = curl_init();

        if ($url) {

            // Set the url, number of POST vars, POST data
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Disabling SSL Certificate support temporarly
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            if ($fields) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
            }

            // Execute post
            $result = curl_exec($ch);

            $logs = array_merge([$result], [$fields]);

            if ($result === false) {

                log_message('error', curl_error($ch) . ' => ANDROID PUSH NOTIFIED FAILED --- ' . json_encode($logs));

                // die('Curl failed: ' . curl_error($ch));
            } else {

                log_message('error', curl_error($ch) . ' => ANDROID PUSH NOTIFIED --- ' . json_encode($logs));
            }

            // Close connection
            curl_close($ch);

            return $result;
        }
    }
}
