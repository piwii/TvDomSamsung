from __future__ import print_function

import hashlib
import logging
import struct
import binascii

import lib.encryption.keys          as keys
from   lib.encryption.aes_decrypt   import * 

from Crypto.Cipher               import AES

import smarterror     as smarterror

BLOCK_SIZE        = 16
SHA_DIGEST_LENGTH = 20

def EncryptParameterDataWithAES(input):

    iv = b"\x00" * BLOCK_SIZE
    output=""
    for num in range(0,128,16):
        cipher = AES.new(keys.wbKey.decode('hex'), AES.MODE_CBC, iv)
        output += cipher.encrypt(input[num:num+16])
    return output
    
def DecryptParameterDataWithAES(input):

    iv = b"\x00" * BLOCK_SIZE
    output=b""
    for num in range(0,128,16):
        cipher = AES.new(keys.wbKey.decode('hex'), AES.MODE_CBC, iv)
        output += cipher.decrypt(input[num:num+16])
    return output

'''
def applySamyGOKeyTransform(input):
    r = rijndael(keys.transKey.decode('hex'), 16)
    return r.encrypt(input)
'''

def generateServerHello(userId, pin):
    
    logging.debug('enter generateServerHello (userId; pin) :' + userId + ' ' + str(pin))

    sha1 = hashlib.sha1()
    sha1.update(str(pin))
    pinHash = sha1.digest()
    aes_key = pinHash[:16]
    logging.debug("AES key: "+aes_key.encode('hex'))
    
    iv = "\x00" * BLOCK_SIZE
    cipher = AES.new(aes_key, AES.MODE_CBC, iv)
    encrypted = cipher.encrypt(keys.publicKey.decode('hex'))
    logging.debug("AES encrypted: "+ encrypted.encode('hex'))
    
    swapped = EncryptParameterDataWithAES(encrypted)
    logging.debug("AES swapped: "+ swapped.encode('hex'))

    data = struct.pack(">I", len(userId)) + str(userId) + str(swapped)
    logging.debug("data buffer: "+data.encode('hex').upper())
    sha1 = hashlib.sha1()
    sha1.update(data)
    dataHash = sha1.digest()
    logging.debug("hash: "+dataHash.encode('hex'))
    serverHello = "\x01\x02" + "\x00"*5  + struct.pack(">I", len(userId)+132) + data + "\x00"*5
    return {"serverHello":serverHello, "hash":dataHash, "AES_key":aes_key}

def parseClientHello(clientHello, dataHash, aesKey, gUserId):
     
    USER_ID_POS     = 15
    USER_ID_LEN_POS = 11
    GX_SIZE         = 0x80

    data = clientHello.decode('hex')
    #logging.debug('data:' + data)
    firstLen=struct.unpack(">I",data[7:11])[0]          # pylint: disable=unused-variable
    userIdLen=struct.unpack(">I",data[11:15])[0]
    #Always equals firstLen????:)
    destLen = userIdLen + 132 + SHA_DIGEST_LENGTH       # pylint: disable=unused-variable 
    
    thirdLen = userIdLen + 132 
    logging.debug("thirdLen: "+str(thirdLen))
    logging.debug("hello: " + data.encode('hex'))
    dest = data[USER_ID_LEN_POS:thirdLen+USER_ID_LEN_POS] + dataHash
    logging.debug("dest: "+dest.encode('hex'))
    
    userId=data[USER_ID_POS:userIdLen+USER_ID_POS]
    logging.debug("userId: " + userId)
    pEncWBGx = data[USER_ID_POS+userIdLen:GX_SIZE+USER_ID_POS+userIdLen]
    logging.debug("pEncWBGx: " + pEncWBGx.encode('hex'))
    pEncGx = DecryptParameterDataWithAES(pEncWBGx)
    logging.debug("pEncGx: " + pEncGx.encode('hex'))

    iv = "\x00" * BLOCK_SIZE
    cipher = AES.new(aesKey, AES.MODE_CBC, iv)
    pGx = cipher.decrypt(pEncGx)
    logging.debug("pGx: " + pGx.encode('hex'))
    bnPGx   = int(pGx.encode('hex'),16)
    bnPrime = int(keys.prime,16)
    bnPrivateKey = int(keys.privateKey,16)

    secret = hex(pow(bnPGx, bnPrivateKey, bnPrime)).rstrip("L").lstrip("0x").decode('hex')
    logging.debug("secret: " + secret.encode('hex'))
    dataHash2 = data[USER_ID_POS+userIdLen+GX_SIZE:USER_ID_POS+userIdLen+GX_SIZE+SHA_DIGEST_LENGTH]
    logging.debug("hash2: " + dataHash2.encode('hex'))
    secret2 = userId + secret
    logging.debug("secret2: " + secret2.encode('hex'))
    sha1 = hashlib.sha1()
    sha1.update(secret2)
    dataHash3 = sha1.digest()
    logging.debug("hash3: " + dataHash3.encode('hex'))
    
    if dataHash2 != dataHash3:
        logging.error("Pin error!!!")
        raise smarterror.SmartTvError('ParseClientHello - Pin error')

    logging.info("Pin OK :)\n")

    flagPos = userIdLen + USER_ID_POS + GX_SIZE + SHA_DIGEST_LENGTH
    if ord(data[flagPos:flagPos+1]):
        logging.error("First flag error!!!")
        raise smarterror.SmartTvError('ParseClientHello - First flag error')

    flagPos = userIdLen + USER_ID_POS + GX_SIZE + SHA_DIGEST_LENGTH
    if struct.unpack(">I",data[flagPos+1:flagPos+5])[0]:
        logging.error("Second flag error!!!")
        raise smarterror.SmartTvError('ParseClientHello - Second flag error')

    sha1 = hashlib.sha1()
    sha1.update(dest)
    dest_hash = sha1.digest()
    logging.debug("dest_hash: " + dest_hash.encode('hex'))
    
    logging.debug("gUserId encoded as utf-8 ?: " + gUserId.encode('utf-8'))
    logging.debug("gUserId as str ?: " + str(gUserId))

    finalBuffer = userId + gUserId.encode('utf-8') + pGx + keys.publicKey.decode('hex') + secret
    logging.debug("finalBuffer: " + finalBuffer.encode('hex'))

    sha1 = hashlib.sha1()
    sha1.update(finalBuffer)
    SKPrime = sha1.digest()
    logging.debug("SKPrime: " + SKPrime.encode('hex'))
    sha1 = hashlib.sha1()
    sha1.update(SKPrime+"\x00")
    SKPrimeHash = sha1.digest()
    logging.debug("SKPrimeHash: " + SKPrimeHash.encode('hex'))
    aes = decrypt_aesKey(SKPrimeHash[:16])
    #ctx = applySamyGOKeyTransform(SKPrimeHash[:16])
    return { "ctx" : aes, "SKPrime" : SKPrime }

def generateServerAcknowledge(SKPrime):

    sha1 = hashlib.sha1()
    sha1.update(SKPrime+"\x01")
    SKPrimeHash = sha1.digest()
    return "0103000000000000000014"+SKPrimeHash.encode('hex').upper()+"0000000000"

def parseClientAcknowledge(clientAck, SKPrime):

    sha1 = hashlib.sha1()
    sha1.update(SKPrime+"\x02")
    SKPrimeHash = sha1.digest()
    tmpClientAck = "0104000000000000000014"+SKPrimeHash.encode('hex').upper()+"0000000000"
    return clientAck == tmpClientAck
