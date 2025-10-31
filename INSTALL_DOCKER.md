# 📦 Installation de Docker Desktop pour Windows

## Méthode 1 : Installation automatique (Recommandée)

Exécutez simplement :

```bash
install-docker.bat
```

Ce script va :
- ✅ Vérifier si Docker est déjà installé
- ✅ Télécharger Docker Desktop automatiquement
- ✅ Lancer l'installateur pour vous

## Méthode 2 : Installation manuelle

### Étape 1 : Télécharger Docker Desktop

1. Allez sur : https://www.docker.com/products/docker-desktop
2. Cliquez sur "Download for Windows"
3. Le fichier `Docker Desktop Installer.exe` sera téléchargé

### Étape 2 : Installer Docker Desktop

1. Double-cliquez sur `Docker Desktop Installer.exe`
2. **Important** : Cochez "Use WSL 2 instead of Hyper-V" si proposé
3. Suivez les instructions de l'installateur
4. Redémarrez votre ordinateur si demandé

### Étape 3 : Démarrer Docker Desktop

1. Après le redémarrage, recherchez "Docker Desktop" dans le menu Démarrer
2. Lancez Docker Desktop
3. Attendez que Docker démarre (icône dans la barre des tâches)

### Étape 4 : Vérifier l'installation

Ouvrez un terminal (PowerShell ou CMD) et tapez :

```bash
docker --version
docker-compose --version
```

Si vous voyez les versions, Docker est correctement installé ! ✅

## Méthode 3 : Installation via Winget (Windows 10/11)

Si vous avez Winget installé :

```bash
winget install Docker.DockerDesktop
```

## ⚠️ Prérequis

- **Windows 10 64-bit**: Pro, Enterprise, ou Education (Build 15063 ou plus récent)
- **Windows 11 64-bit**: Toute version
- **WSL 2** : Docker Desktop utilisera WSL 2 (installé automatiquement si nécessaire)
- **Virtualisation** : Activée dans le BIOS (généralement déjà active)

## 🔧 Activation de la virtualisation

Si Docker vous demande d'activer la virtualisation :

1. Redémarrez votre PC
2. Appuyez sur `F2`, `F10`, `F12`, `Del` ou `Esc` (selon votre PC) au démarrage
3. Allez dans "Advanced" ou "System Configuration"
4. Activez "Virtualization Technology" ou "Intel VT-x" ou "AMD-V"
5. Sauvegardez et redémarrez

## ✅ Vérification après installation

Une fois Docker Desktop démarré, testez :

```bash
docker run hello-world
```

Si vous voyez "Hello from Docker!", tout fonctionne ! 🎉

## 🚀 Prochaine étape

Une fois Docker installé et démarré, exécutez :

```bash
docker-start.bat
```

Cela lancera l'application Mon Miam Miam automatiquement.

## 🆘 Problèmes courants

### Docker ne démarre pas

1. Vérifiez que la virtualisation est activée dans le BIOS
2. Vérifiez que WSL 2 est installé : `wsl --status`
3. Redémarrez Docker Desktop
4. Redémarrez votre PC

### "WSL 2 installation is incomplete"

```bash
wsl --update
wsl --set-default-version 2
```

Puis redémarrez Docker Desktop.

### Problèmes de permissions

Exécutez le terminal en tant qu'administrateur.

---

**Besoin d'aide ?** Consultez la documentation Docker : https://docs.docker.com/desktop/install/windows-install/

