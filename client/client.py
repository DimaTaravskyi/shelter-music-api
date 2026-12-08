# -*- coding: utf-8 -*-
"""
Консольний клієнт для Shelter of Music API.
Перед запуском у іншому терміналі запустіть сервер:
    php -S localhost:8000 -t public
"""
import sys
import requests

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

BASE_URL = "http://localhost:8000/api.php"


def show_genre(genre: str) -> None:
    r = requests.get(BASE_URL, params={"genre": genre}, timeout=5)
    print(f"GET {r.url}")
    print(f"  Код стану: {r.status_code}")

    data = r.json()

    if r.status_code == 404:
        print(f"  Помилка сервера: {data['error']}")
        return

    print(f"  Жанр: {data['genre']} (треків: {data['count']})")
    for i, track in enumerate(data["tracks"], start=1):
        print(f"    {i}. {track['author']} — {track['name']}")


def main() -> None:
    # 1. Отримуємо перелік доступних жанрів
    r = requests.get(BASE_URL, timeout=5)
    r.raise_for_status()
    info = r.json()
    print(f"=== {info['project']} ===")
    print("Доступні жанри:", ", ".join(info["genres"]))
    print()

    # 2. Запити існуючих жанрів
    show_genre("LO-FI")
    print()
    show_genre("PHONK")
    print()

    # 3. Запит неіснуючого жанру (перевірка 404)
    show_genre("METAL")


if __name__ == "__main__":
    main()