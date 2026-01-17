<?php

namespace App\Application\Cli;

use App\Infrastructure\Api\EmailLabs\EmailLabsClient;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class TestMail  extends Command
{
    public static $defaultName = 'app:test_mail_emaillabs';

    public function __construct(
        private EmailLabsClient $emailLabsClient,
        private $emailLabsAppKey,
        private $emailLabsSecretKey
    )
    {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {


        $curl = curl_init();
        $url = "https://api.emaillabs.net.pl/api/new_sendmail";

        $appkey = $this->emailLabsAppKey;
        $secret = $this->emailLabsSecretKey;
        $data = array(
            'to' => array(
                "tomaszmroz99@gmail.com"=>""
            ),
            'smtp_account' => '1.asf.smtp',
            'subject' => 'tesr',
            'html' => 'or you can use HTML insted tamplate_id',
            'text' => 'you can also add TEXT part',
            'from' => 'tomaszmroz99@gmail.com',
            'from_name' => 'My Company Name'
        );


        curl_setopt($curl, CURLOPT_POST, 1);
        //Transfer of data to POST
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query( $data ));
        //Setting the authentication type
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl, CURLOPT_USERPWD , "$appkey:$secret");
        //Transfer URL action
        curl_setopt($curl, CURLOPT_URL, $url);
        //Settings of the return from the server
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        //Download results
        $result = curl_exec($curl);
        echo $result;


        return 0;
    }

}