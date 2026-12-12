import csv, sqlite3, sys
from pathlib import Path
if len(sys.argv)!=3: raise SystemExit('Usage: python qa/export_sus.py database/database.sqlite sus_export.csv')
with sqlite3.connect(Path(sys.argv[1]).resolve().as_uri()+'?mode=ro',uri=True) as db:
    rows=db.execute('SELECT id, answers, score FROM sus_responses ORDER BY id').fetchall()
import json
with open(sys.argv[2],'x',newline='',encoding='utf-8-sig') as f:
    w=csv.writer(f);w.writerow(['response_id',*[f'q{i}' for i in range(1,11)],'score'])
    for rid,answers,score in rows:w.writerow([rid,*json.loads(answers),score])
print(f'{len(rows)} responses exported')
