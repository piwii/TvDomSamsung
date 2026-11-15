import requests
import lib.smarterror as smarterror
import logging

class HttpWrapper:

    @staticmethod
    def post(url, content, time_out, func_):
        try:
            response = requests.post(url, content, time_out)
            '''
            except Exception as _e:
                raise smarterror.SmartTvError('Http error - {0}, error code {1}' . format(func_, _e.message.reason.args[1]))
            '''
        except (
            requests.HTTPError,
            requests.exceptions.ConnectTimeout,
            requests.exceptions.ConnectionError
        ) as _e:    raise smarterror.SmartTvError('Http error - {0}, error code {1}' . format(func_, _e.message.reason.args[1]))

        if response.status_code !=  requests.status_codes.codes.OK :
            raise smarterror.SmartTvError('Http error - {0}, error code {1}' . format(func_, _e.message.reason.args[1]))
        
        logging.debug('{0} response:"{1}"'  . format(func_, str(response.text)))
        return response.text

 
    @staticmethod
    def get(url, time_out, func_):
        try:
            response = requests.get(url, timeout=time_out)
        except (
            requests.HTTPError,
            requests.exceptions.ConnectTimeout,
        ) as _e:

        #except requests.ConnectTimeout  as _e:
            raise smarterror.SmartTvError('Http error - {0}, error code {1}' . format(func_, _e.message.reason.args[1]))
            
        except (
            requests.exceptions.ConnectionError

        ) as _e:

        #except requests.ConnectTimeout  as _e:
            raise smarterror.SmartTvError('Http error - {0}, error code {1}' . format(func_, _e.message))
            
        if response.status_code !=  requests.status_codes.codes.OK :
            raise smarterror.SmartTvError('Http error - {0}, error code {1}' . format(func_, _e.message.reason.args[1]))

        logging.debug('{0} response:"{1}"'  . format(func_, str(response.text)))
        return response.text


