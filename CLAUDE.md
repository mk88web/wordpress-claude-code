# mio-tema – istruzioni per Claude

## Il progetto
- Tema a blocchi WordPress (theme.json v3, WP 6.6+, PHP 8.1+).
- Il branch main va online in automatico: non lavorare mai su main.

## Come lavorare
- Un branch per ogni modifica: feature/…, fix/…, style/…
- Colori e font solo da theme.json, mai scritti a mano nel CSS.

## Prima di ogni push
- Esegui bash scripts/check.sh e fermati se fallisce.

## Prima di aprire la pull request
- Aggiorna Version in style.css e aggiungi la voce in CHANGELOG.md,
  con un commit dedicato sul branch di lavoro.

## Mai
- Committare password, chiavi, .env o wp-config.php.
- Usare git push --force o -f.
- Fare commit o push direttamente su main.
