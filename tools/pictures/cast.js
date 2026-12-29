// the people who live in Zedville, by name
const T = (color, neck = 'round', o = {}) => ({ color, neck, ...o }), L = (color, kind = 'trousers', o = {}) => ({ color, kind, ...o });
export const C = {
  clerk: { hair: 'bob', color: '#4A2A20', skin: '#F7CBAB', eyes: '#7A4A28', top: T('#2FA9B8', 'shirt', { sleeve: 'long' }), tie: '#23506B', legs: L('#2F4A66') },
  lola: { hair: 'long', color: '#3A2018', skin: '#EDB48C', eyes: '#6B4020', top: T('#FF7F7F'), legs: L('#3E6AA8') },
  boss: { hair: 'bob', color: '#7A3B22', skin: '#F7CBAB', eyes: '#4B8A62', top: T('#FFFFFF', 'v', { sleeve: 'long' }), jacket: '#D9485A', legs: L('#2B3550', 'skirt', { len: .5, tights: '#4A4A5E' }), shoes: '#2B2F3A', sole: '#1B1F28' },
  aisha: { hair: 'hijab', color: '#36A79A', skin: '#E5AB84', eyes: '#6B4020', top: T('#FFE2B8', 'round', { sleeve: 'long' }), legs: L('#5B86C4', 'skirt', { len: .3, tights: '#3B4F72' }) },
  nia: { hair: 'afro', color: '#2B1A14', skin: '#9A6040', eyes: '#5A3420', top: T('#FFC23D', 'collar', { trim: '#FFFFFF' }), legs: L('#7A5FC4', 'skirt') },
  mei: { hair: 'fringe', color: '#231A1A', skin: '#F6CFAC', eyes: '#5A3420', top: T('#9C7BE0', 'round'), legs: L('#3E4E7E') },
  ben: { sex: 'm', hair: 'short', color: '#3A2418', skin: '#E0A87E', eyes: '#6B4A2A', top: T('#5B9BE0', 'round'), legs: L('#4A5A72') },
  suit: { sex: 'm', hair: 'short', color: '#3A2418', skin: '#E0A87E', eyes: '#6B4A2A', top: T('#F8FAFC', 'shirt', { sleeve: 'long' }), jacket: '#34558C', tie: '#E8705C', legs: L('#2A3A5C'), shoes: '#6A4030', sole: '#2A1A12' },
  omar: { sex: 'm', hair: 'curly', color: '#231612', skin: '#875336', eyes: '#5A3420', top: T('#2FB095', 'round'), legs: L('#D9B078') },
  leo: { sex: 'm', hair: 'quiff', color: '#C98B45', skin: '#F9D0B2', eyes: '#4F87B4', top: T('#FF8A5C', 'round'), legs: L('#3E6AA8') },
  grandpa: { sex: 'm', hair: 'crop', color: '#E2DED8', age: 1, skin: '#F2C0A0', eyes: '#5A7EA2', glasses: '#4A3428', top: T('#78B072', 'shirt', { sleeve: 'long' }), legs: L('#9A7C5E'), belly: 1, shoes: '#8A5A3A' },
  grandma: { hair: 'bun', color: '#E6E2DC', age: 1, skin: '#F6CBAE', eyes: '#5A7A9A', glasses: '#A8485A', top: T('#C3ACE8', 'collar', { sleeve: 'long', trim: '#FFFFFF' }), legs: L('#7A689A', 'skirt', { len: .4 }), shoes: '#B5654A' },
  girl: { kid: 1, s: .74, hair: 'bunches', color: '#3E2620', skin: '#FBD2B4', eyes: '#8A5A30', top: T('#FF8FAE', 'collar', { trim: '#FFFFFF', buttons: '#FFF6E8' }), legs: L('#FF8FAE', 'dress', { len: .42 }), shoes: '#B5603A', sole: '#4A2A1C' },
  boy: { kid: 1, s: .72, sex: 'm', hair: 'curly', color: '#2F1C16', skin: '#B57A52', eyes: '#5A3420', top: T('#3EC0D4', 'round'), legs: L('#FFAE45', 'shorts'), mouth: 'open' },
  zoe: { kid: 1, s: .86, hair: 'pony', color: '#B05E30', skin: '#FBD2B4', eyes: '#4B8A62', top: T('#34B394', 'round', { trim: '#FFFFFF' }), legs: L('#4A72B0') },
  max: { kid: 1, s: .86, sex: 'm', hair: 'short', color: '#30201A', skin: '#F0BC96', eyes: '#6B4020', top: T('#FF7F7F', 'round', { stripes: '#FFF6E3' }), legs: L('#4A72B0') },
  worker: { sex: 'm', hair: 'short', color: '#30201A', skin: '#D69B70', eyes: '#6B4020', top: T('#4A8CD0', 'round', { sleeve: 'long' }), legs: L('#35588A'), vest: '#FF9F2E', hat: { kind: 'helmet', color: '#FFCB3D', trim: '#F0AE20' }, shoes: '#8A5A34' },
  // «The pact»: the café opposite, the player's mother, the friend who spies and the inspector
  otto: { sex: 'm', hair: 'curly', color: '#6B4226', skin: '#F2C3A0', eyes: '#5A6B3A', moustache: 1, top: T('#FFFFFF', 'shirt', { sleeve: 'long' }), apron: '#E2473C', legs: L('#3E4E6E') },
  mother: { hair: 'bun', color: '#A9A6A2', tie: '#4E7FC4', skin: '#EDB994', eyes: '#6B4A2A', age: .5, top: T('#F4EEE2', 'round', { sleeve: 'long' }), jacket: '#3F74BD', legs: L('#4A5A72', 'skirt', { len: .4, tights: '#6A5A50' }), shoes: '#7A4A34' },
  spy: { sex: 'm', hair: 'crop', color: '#8A5A34', skin: '#F0BE98', eyes: '#4F87B4', shades: '#1B242A', hat: { kind: 'cap', color: '#FFCB3D' }, top: T('#7FA8C9', 'shirt', { sleeve: 'long' }), jacket: '#B98A55', legs: L('#4A5A72') },
  inspector: { hair: 'fringe', color: '#1E1A1C', skin: '#D9A47C', eyes: '#4A3420', top: T('#FFFFFF', 'shirt', { sleeve: 'long' }), jacket: '#5F7A90', legs: L('#4F687C'), shoes: '#2B2F3A', sole: '#1B1F28' },
  // «What about my job?»: the emperor, the queen and the inventor of the stocking machine, and a tailor of Paris
  vespasian: { sex: 'm', hair: 'crop', color: '#E2DED8', age: .7, skin: '#EDB994', eyes: '#5A4A32', hat: { kind: 'laurel', color: '#D9A82E' }, top: T('#FFFFFF', 'round'), legs: L('#FFFFFF', 'dress', { gown: 1 }), toga: { color: '#FFFFFF', trim: '#8E3F8F' }, shoes: '#8A4A2E', sole: '#4A2A1C', belly: 1 },
  elizabeth: { hair: 'curly', color: '#C4501F', skin: '#FBE3D3', eyes: '#5A4A32', hat: { kind: 'crown', color: '#F2B82E', trim: '#D8344A' }, ruff: '#FFFFFF', top: T('#B0263C', 'round', { sleeve: 'long', puff: 1 }), legs: L('#B0263C', 'dress', { gown: 2, panel: '#FFF1CE', trim: '#E9B53A' }), belt: '#E9B53A', shoes: '#7A1E2E' },
  lee: { sex: 'm', hair: 'short', color: '#5A3A22', beard: 1, skin: '#F2C3A0', eyes: '#5A6B3A', hat: { kind: 'beret', color: '#2F3A52', trim: '#FFFFFF' }, ruff: '#FFFFFF', top: T('#FFF6E3', 'round', { sleeve: 'long', puff: 1 }), jacket: '#3F6B5A', legs: L('#2F4A40', 'shorts', { tights: '#FFF6E3' }), socks: 'none', shoes: '#4A2E1E', sole: '#2A1A12' },
  tailor: { sex: 'm', hair: 'curly', color: '#5A3A22', moustache: 1, skin: '#F0BE98', eyes: '#5A4A32', top: T('#FFFDF6', 'shirt', { sleeve: 'long' }), vest: '#7A4E3A', plainVest: 1, tape: '#FFD23F', legs: L('#5A6472'), shoes: '#4A2E1E', sole: '#2A1A12' },
  guard: { sex: 'm', hair: 'short', color: '#30201A', skin: '#9A6040', eyes: '#5A3420', top: T('#34558C', 'shirt', { sleeve: 'long' }), legs: L('#28406C'), tie: '#1B2A48', badge: '#F2B02E', hat: { kind: 'police' }, shoes: '#22262C', sole: '#15181C' },
};
export const who = (n, o = {}) => ({ ...C[n], ...o, top: { ...(C[n].top || {}), ...(o.top || {}) }, legs: { ...(C[n].legs || {}), ...(o.legs || {}) } });
// arms: useful poses (left hand is the person's left)
// useful poses, in the person's own measures (left hand is the person's left)
export const H = {
  wave: { local: 1, r: [-.47, 1.38, .16, { dir: [-.2, 1, .1], palm: [0, 0, 1], curl: .1 }] },
  waveL: { local: 1, l: [.47, 1.38, .16, { dir: [.2, 1, .1], palm: [0, 0, 1], curl: .1 }] },
  front: { local: 1, l: [.12, .86, .3, {}], r: [-.12, .86, .3, {}] },
  point: { local: 1, r: [-.46, 1.26, .26, { dir: [-.6, .7, .4], curl: .5 }] },
  up: { local: 1, l: [.45, 1.42, .1, { dir: [.25, 1, 0], palm: [0, 0, 1], curl: .15 }], r: [-.45, 1.42, .1, { dir: [-.25, 1, 0], palm: [0, 0, 1], curl: .15 }] },
  hold: { local: 1, r: [-.12, .93, .33, { dir: [.3, .6, .7], curl: .7 }] },
};
