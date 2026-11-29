"""
Script de déploiement FTP rapide pour InfinityFree (après installation de WordPress via Softaculous).
Dépose uniquement le thème (joyeux-royale-nuptiale) et l'extension (jrn-evenementiel) dans /htdocs/wp-content/,
en respectant strictement la limite de taille de fichiers d'InfinityFree (tous les fichiers < 1,2 Mo).
"""
import ftplib
import getpass
import os


def ensure_remote_dir(ftp, remote_dir):
    parts = [p for p in remote_dir.split("/") if p]
    current = ""
    for part in parts:
        current += "/" + part
        try:
            ftp.cwd(current)
        except ftplib.error_perm:
            ftp.mkd(current)
            ftp.cwd(current)


def upload_tree(ftp, local_root, remote_root):
    for dirpath, _, filenames in os.walk(local_root):
        rel = os.path.relpath(dirpath, local_root).replace("\\", "/")
        target_dir = remote_root if rel == "." else f"{remote_root}/{rel}"
        ensure_remote_dir(ftp, target_dir)
        for fname in filenames:
            local_file = os.path.join(dirpath, fname)
            ftp.cwd(target_dir)
            with open(local_file, "rb") as f:
                ftp.storbinary(f"STOR {fname}", f)
            print(f"Uploadé : {target_dir}/{fname}")


def main():
    print("=== Déploiement FTP Joyeux Royale Nuptiale sur InfinityFree ===")
    host = input("Hôte FTP (ex: ftpupload.net) [ftpupload.net] : ").strip() or "ftpupload.net"
    user = input("Nom d'utilisateur FTP (ex: if0_12345678) : ").strip()
    pwd = getpass.getpass("Mot de passe FTP : ").strip()
    htdocs = input("Dossier cible du domaine [/htdocs] : ").strip() or "/htdocs"
    htdocs = "/" + htdocs.strip("/")

    base_dir = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    theme_src = os.path.join(base_dir, "wp-src", "themes", "joyeux-royale-nuptiale")
    plugin_src = os.path.join(base_dir, "wp-src", "plugins", "jrn-evenementiel")

    ftp = ftplib.FTP(host, timeout=30)
    ftp.login(user, pwd)
    print("Connexion FTP réussie.")

    upload_tree(ftp, theme_src, f"{htdocs}/wp-content/themes/joyeux-royale-nuptiale")
    upload_tree(ftp, plugin_src, f"{htdocs}/wp-content/plugins/jrn-evenementiel")

    ftp.quit()
    print("\nDéploiement terminé ! Rendez-vous dans votre /wp-admin/ pour activer le thème et l'extension.")


if __name__ == "__main__":
    main()
