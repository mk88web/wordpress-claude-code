# WordPress con Claude Code — tema di partenza

Il punto di partenza per sviluppare e pubblicare un tema WordPress a blocchi con Claude Code, GitHub e un deploy automatico sul server, mantenendo sotto il tuo controllo le decisioni che contano.

Questo repository accompagna la guida gratuita **[Sviluppare e aggiornare WordPress con Claude Code](https://www.mirkociesco.it/blog/gestire-wordpress-con-claude-code/)** di [Mirko Ciesco](https://www.mirkociesco.it/). La guida spiega ogni file passo passo, con i prompt da dare a Claude Code e le verifiche da fare prima di pubblicare: il PDF si scarica dall'articolo, senza registrazione.

## Cosa c'è dentro

```text
├── style.css                    carta d'identità del tema (Version)
├── theme.json                   palette e font chiusi: il cliente sceglie dentro il brand
├── functions.php                carica style.css anche sul sito
├── templates/                   index, page, single
├── parts/                       header e footer
├── patterns/hero.php            un pattern di esempio
├── CHANGELOG.md                 cosa cambia a ogni versione
├── CLAUDE.md                    le regole del progetto per Claude Code
├── .claude/settings.json        permessi (allow, ask, deny) e hook
├── scripts/check.sh             controlli prima del push e prima del deploy
├── scripts/guard-push.sh        hook: blocca i push forzati e quelli che non passano i controlli
└── .github/workflows/deploy.yml controlli e deploy via rsync su SSH, con prova a vuoto
```

## Come usarlo

1. Clicca **Use this template** e crea il tuo repository (privato, se è il tema di un cliente).
2. Clonalo dentro `wp-content/themes/` del tuo WordPress locale e rinomina `mio-tema` nei file con il nome del tuo progetto.
3. Apri Claude Code nella cartella e dagli il primo prompt:

> Leggi CLAUDE.md e i file di questo tema. Verifica quali strumenti ho installato (git, gh, php, jq) e aiutami a personalizzare palette, font e nome del tema. Procediamo una fase alla volta e fermati prima di qualsiasi operazione che pubblica o cancella file.

4. Prima di attivare il deploy, segui il capitolo 6 della guida: utente e chiave di deploy, Secrets su GitHub, backup della cartella sul server e prima esecuzione in modalità prova.

## Requisiti

WordPress 6.6 o successivo, PHP 8.1 o successivo, Git, [GitHub CLI](https://cli.github.com/), PHP e `jq` da terminale, [Claude Code](https://code.claude.com/) (piano Claude Pro, Max, Ultra, Team, Enterprise o account Console).

Se l'hosting non ha l'accesso SSH, la guida spiega la variante del workflow con FTPS.

## Licenza

Codice rilasciato con licenza [MIT](LICENSE). La guida in PDF resta di Mirko Ciesco: puoi condividerla citando la fonte.
