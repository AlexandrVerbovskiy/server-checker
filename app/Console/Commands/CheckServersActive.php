<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\TrelloController;
use App\Models\ScrappingEmails;
use App\Models\ServerLink;
use Dotenv\Util\Str;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\DomCrawler\Crawler;

class CheckServersActive extends Command
{
    protected $signature = 'command:check-servers';

    private $chat_id = '-4189246733';
    private $send_message_link = "https://api.telegram.org/bot7061231501:AAHJT_kFsVC6f9F39ChUyWDKkhOFcmbW2ng/sendMessage";

    public function sendTelegramMessage($message)
    {
        $message = urlencode($message);
        $client = new Client();
        $url = $this->send_message_link . "?chat_id=" . $this->chat_id . "&text=$message";
        $client->request('get', $url);
    }

    public function handle()
    {
        $links = ServerLink::getList();

        foreach ($links as $link) {
            $client = new Client();

            try {
                $client->get($link["link"]);
                ServerLink::setActiveById($link["id"], true);
            }catch(\Exception $e){
                ServerLink::setActiveById($link["id"], false);
                $message = "Server request failed\n";
                $message.= "Link: ".$link["link"]."\n";
                $message.="Error message: ".$e->getMessage();
                $this->sendTelegramMessage($message);
            }
        }
    }
}
