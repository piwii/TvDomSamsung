PROGRESS_FILE=/tmp/dependancy_TvDomSamsung_in_progress
if [ ! -z $1 ]; then
	PROGRESS_FILE=$1
fi

touch ${PROGRESS_FILE}

echo 0 > ${PROGRESS_FILE}
sudo pip install websocket-client

echo 17 > ${PROGRESS_FILE}
sudo pip install rijndael

echo 34 > ${PROGRESS_FILE}
sudo pip install ipaddress

echo 51 > ${PROGRESS_FILE}
sudo pip install pycryptodome

echo 68 > ${PROGRESS_FILE}
sudo pip install aenum

echo 75 > ${PROGRESS_FILE}
sudo pip install requests

script="$0"
basename="$(dirname $script)"

echo 80 > ${PROGRESS_FILE}
echo "suppression scripts python" > ${PROGRESS_FILE}
sudo find "$basename/smartJHDaemon" -type f -iname \*.pyc -delete
 
echo 90 > ${PROGRESS_FILE}
echo "compilation scripts python" > ${PROGRESS_FILE}
sudo python3 -m compileall -f "$basename/smartJHDaemon" 

echo 95 > ${PROGRESS_FILE}
echo "change owner" > ${PROGRESS_FILE}
sudo chown www-data:www-data -R "$basename/smartJHDaemon"

echo 100 > ${PROGRESS_FILE}
echo "Everything is successfully installed!"

rm ${PROGRESS_FILE}




