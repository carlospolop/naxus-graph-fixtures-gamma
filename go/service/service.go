package service
import "example.com/naxus/gamma/store"
func Read(key string) string { return store.Load(key) }
