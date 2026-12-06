# mio-tema – istruzioni per Claude

## Il progetto
- Tema a blocchi WordPress (theme.json v3, WP 6.6+, PHP 8.1+).
- Il branch main va online in automatico: non lavorare mai su main.

## Come lavorare
- Un branch per ogni modifica: feature/…, fix/…, style/…
- Colori e font solo da theme.json, mai scritti a mano nel CSS.
- Stile con le classi di Tailwind CSS v4 (src/tailwind.css): usa solo i
  colori del tema (text-primario, bg-chiaro…), mai valori inventati.
- Dopo ogni modifica alle classi esegui npm run build. assets/css/ non va
  su GitHub: il CSS lo genera il workflow.
- Icone: solo Lucide. Copia l'SVG da node_modules/lucide-static/icons/
  in assets/icons/ e inseriscilo con mio_tema_icona( 'nome' ).

## Prima di ogni push
- Esegui bash scripts/check.sh e fermati se fallisce.

## Prima di aprire la pull request
- Aggiorna Version in style.css e aggiungi la voce in CHANGELOG.md,
  con un commit dedicato sul branch di lavoro.

## Mai
- Committare password, chiavi, .env o wp-config.php.
- Usare git push --force o -f.
- Installare pacchetti npm senza chiedermelo.
- Fare commit o push direttamente su main.
