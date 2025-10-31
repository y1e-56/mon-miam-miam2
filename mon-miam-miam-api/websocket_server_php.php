<?php
// Serveur WebSocket PHP simple avec Ratchet (composer require cboden/ratchet)
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;

require __DIR__ . '/vendor/autoload.php';

class DemoWs implements MessageComponentInterface {
    public function onOpen(ConnectionInterface $conn) {
        $conn->send(json_encode(['type'=>'welcome','data'=>'WS connecté !']));
        $conn->demoInterval = React\EventLoop\Loop::addPeriodicTimer(10, function() use ($conn) {
            $type = rand(0,1) ? 'new_order' : 'new_complaint';
            $conn->send(json_encode([
                'type' => $type,
                'data' => [
                    'id' => rand(1000,9999),
                    'text'=>'Message PHP demo',
                    'created_at'=>date('c')
                ]
            ]));
        });
    }
    public function onClose(ConnectionInterface $conn) {
        if (isset($conn->demoInterval)) React\EventLoop\Loop::cancelTimer($conn->demoInterval);
    }
    public function onMessage(ConnectionInterface $from, $msg) {}
    public function onError(ConnectionInterface $conn, \Exception $e) { $conn->close(); }
}

$server = IoServer::factory(
    new HttpServer(new WsServer(new DemoWs())),
    8080 // port
);

$server->run();
