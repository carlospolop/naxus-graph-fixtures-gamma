from .store import GammaStore

def read_value(key):
    return GammaStore().load(key)
