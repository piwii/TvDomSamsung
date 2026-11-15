#from 	base64 		import b64decode
#from 	base64 		import b64encode
import 	logging
from 	Crypto.Cipher 	import AES
#from 	hashlib 		import md5

import 	binascii

# Padding for the input string --not
# related to encryption itself.
BLOCK_SIZE = 16  # Bytes
pad = lambda s: s + (BLOCK_SIZE - len(s) % BLOCK_SIZE) * \
					chr(BLOCK_SIZE - len(s) % BLOCK_SIZE)
unpad = lambda s: s[:-ord(s[len(s) - 1:])]

class AESCipher:

	
	def __init__(self, key, session_id):
		#self.key = binascii.unhexlify(key)
		self.key = key
		self.session_id = session_id

	def decrypt(self, enc):
		cipher = AES.new(self.key, AES.MODE_ECB)
		#return unpad(cipher.decrypt(binascii.unhexlify(enc)))
		return unpad(cipher.decrypt(enc))

	def encrypt(self, raw):
		cipher = AES.new(self.key, AES.MODE_ECB)
		toEncode = pad(raw).encode('utf8')
		logging.debug('toEncode as utf-8 -> ' + toEncode)
		return cipher.encrypt(toEncode)


	def encode (self, text):
		resu = ''
		text = text.encode('hex')
		i = 0
		while i < len(text) -2:
			resu += str(int(text[i:i+2], 16)) + ','
			i +=2
		resu += str(int( text[i:i+2], 16))
		return resu        

	def encode_ascii(self, arr_int):
		resu = ''
		for i in arr_int:
			resu +=  chr(i)
		return binascii.b2a_hex(resu)		

	def encryptToInt(self,raw):
		return self.encode( self.encrypt(raw))