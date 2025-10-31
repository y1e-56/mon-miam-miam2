const WebSocket = require('ws');

const wss = new WebSocket.Server({ port: 8080, path: '/ws' });

wss.on('connection', (ws) => {
  ws.send(JSON.stringify({ type: "welcome", data: "WS connecté !" }));
  // Fake event toutes les 5s : alternance commandes/réclamations pour démo
  let toggle = true;
  const interval = setInterval(() => {
    if (toggle) {
      ws.send(JSON.stringify({ type: 'new_order', data: { id: Math.floor(Math.random()*10000), user: { name: "Démo" }, status: "pending", items: [{ name:'test plat', quantity:2 }], created_at: new Date().toISOString() } }));
    } else {
      ws.send(JSON.stringify({ type: 'new_complaint', data: { id: Math.floor(Math.random()*10000), subject: "Réclamation démo", description: "Problème d'exemple !", status: "pending", created_at: new Date().toISOString() } }));
    }
    toggle = !toggle;
  }, 5000);
  ws.on('close', () => clearInterval(interval));
});

console.log('WebSocket serveur demo running on ws://localhost:8080/ws');
