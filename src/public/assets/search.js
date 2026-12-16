// Vietnamese names can be typed with or without accents.
function searchKey(value) {
  return value.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '').replaceAll('đ', 'd').trim();
}
