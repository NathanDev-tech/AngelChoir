function downloadCalendar(event) {
  const escapeText = value => value.replace(/\\/g, '\\\\')
    .replace(/\r\n|\r|\n/g, '\\n').replace(/[,;]/g, '\\$&');

  // Fold by UTF-8 byte count so Vietnamese characters stay intact.
  const encoder = new TextEncoder();
  function fold(line) {
    let result = '';
    let bytes = 0;
    for (const character of line) {
      const size = encoder.encode(character).length;
      if (bytes + size > 75) {
        result += '\r\n ';
        bytes = 1;
      }
      result += character;
      bytes += size;
    }
    return result;
  }

  const stamp = new Date().toISOString().replace(/[-:]/g, '').replace(/\.\d+Z$/, 'Z');
  const lines = [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//AngelChoir//Bac Hoa//VI',
    'BEGIN:VEVENT',
    'UID:' + event.id + '@angelchoir.onrender.com',
    'DTSTAMP:' + stamp,
    'DTSTART:' + event.utc,
    'SUMMARY:' + escapeText(event.title),
    'LOCATION:' + escapeText(event.location),
    'DESCRIPTION:' + escapeText(event.notes),
    'END:VEVENT',
    'END:VCALENDAR',
    '',
  ];
  const file = new Blob([lines.map(fold).join('\r\n')], { type: 'text/calendar;charset=utf-8' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(file);
  link.download = 'ca-doan-' + event.utc.slice(0, 8) + '.ics';
  link.click();
  setTimeout(() => URL.revokeObjectURL(link.href), 30000);
}
