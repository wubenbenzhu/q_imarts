<?php
$times = time();

$url="https://graph.facebook.com/v11.0/154907382592705/events?access_token=EAANOLw2He4IBAMrkDqH1qLbGQqOiEjJNlskiq4RiZAOO7qWSUPD8PoTHSBvQztZCZCFgY7y3gHbJS7YZALirlkZCZAAaKTXXdgl4LmZByWfnaYXztTeRQGMbBVSaEuHubwVQ6WZAbmfBLnSEpwYtAvZBalrU17lwNBtEOr9Ey1P02F5jN2co9tQFa";
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
    "Content-Type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);


$data = '{
   "data": [
    {
      "action_source": "website",
      "event_id": 12345,
      "event_name": "Purchase",
      "event_time": '.$times.',
	  "custom_data": {
            "value": 6666,
            "currency": "HKD"
         },
      "user_data": {
        "client_user_agent": "Mozilla/5.0 (iPhone; CPU iPhone OS 13_3_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.5 Mobile/15E148 Safari/604.1",
        "em": "f660ab912ec121d1b1e928a0bb4bc61b15f5ad44d5efdc4e1c92a25e99b8e44a"
      }
	  
    }
  ],
  "test_event_code": "TEST35500"
}';

curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

$resp = curl_exec($curl);
curl_close($curl);
var_dump($resp);
?>










?>