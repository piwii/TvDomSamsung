import event

class Publisher(object):
    # Set event object in class declaration.
    evt_foo = event.Event('here comes foo')

    def foo(self):
        # Do some actions and fire event.
        self.evt_foo()

# Event handler may be a function or a instance method etc.
# Every handler must accept two arguments; a sender and an event-specific 
# parameter.