# Architecture: psr/container (PSR-11)

## Purpose

This package defines PSR-11: Container Interface. It provides a minimal contract
for dependency injection containers, enabling libraries and frameworks to accept
any PSR-11 compliant container without coupling to a specific implementation.

## PSR Standard

**PSR-11** — https://www.php-fig.org/psr/psr-11/

## Directory Structure

```
src/
  Container_Interface.php            — Read-only interface to retrieve services
  Container_Exception_Interface.php  — Marker for all container exceptions
  Not_Found_Exception_Interface.php  — Thrown when an identifier has no binding
```

## Key Design Decisions

### Read-only interface
PSR-11 intentionally defines only `get()` and `has()`. There is no `bind()` or
`register()` method because container configuration APIs vary wildly between
implementations. The standard only governs consumption of a container, not
its setup.

### has() does not guarantee get() succeeds
`has($id)` returning true means the container knows about $id, but the bound
factory may still throw during construction. `has()` is a lightweight existence
check, not a health check.

### Two exception types
- `Container_Exception_Interface` — any error during retrieval (misconfiguration,
  circular dependency, factory exception).
- `Not_Found_Exception_Interface` extends it — specifically signals an unknown id.

This hierarchy lets consumers catch only "not found" errors separately from
construction errors.

## Extension Points

- Implement `Container_Interface` to build a custom DI container.
- Implement `Not_Found_Exception_Interface` for the container's "no binding" error.
- Implement `Container_Exception_Interface` for other construction-time errors.

## Dependency Flow

```
Framework / library code
    └── Container_Interface  (injected as a service locator)
            └── get(id) → any registered service object
```

Well-designed libraries accept specific dependencies via constructor injection
rather than using the container as a service locator at call sites.
