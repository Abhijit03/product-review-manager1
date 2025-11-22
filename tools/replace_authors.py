#!/usr/bin/env python3
import json
import hashlib
from pathlib import Path

NAMES = [
    "Aarav Sharma",
    "Vivaan Patel",
    "Arjun Singh",
    "Vihaan Kumar",
    "Aditya Gupta",
    "Aryan Rao",
    "Sai Iyer",
    "Krishna Reddy",
    "Rohan Mehta",
    "Kabir Nair",
    "Kabir Shah",
    "Ishaan Joshi",
    "Ananya Kapoor",
    "Sneha Desai",
    "Priya Menon",
    "Sakshi Verma",
    "Neha Kulkarni",
    "Pooja Naik",
    "Manish Agarwal",
    "Ritika Chawla",
    "Karan Bhatt",
    "Siddharth Bose",
    "Mitali Sinha",
    "Rajesh Nambiar",
    "Deepa Ghosh",
    "Harsh Vora",
    "Anil Chandran",
    "Meera Pillai",
    "Sanjay Roy",
    "Bhavna Joshi",
    "Yash Khatri",
    "Tara Rani",
    "Lakshmi Rao",
    "Gautam Sen",
    "Shreya Dutta",
    "Devika Iyer",
    "Nikhil Bhatia",
    "Ramesh Kumar",
    "Sonia Patel",
    "Uday Kapoor",
    "Vandana Sharma",
    "Ankit Yadav",
    "Priyanka Chatterjee",
    "Kajal Gupta",
    "Samar Mishra",
    "Rajiv Menon",
    "Hema Nair",
    "Arjun Kapoor",
    "Suresh Rao"
]

def pick_name(key: str, index: int) -> str:
    h = int(hashlib.sha1((key + str(index)).encode('utf-8')).hexdigest(), 16)
    return NAMES[h % len(NAMES)]

def replace_author_names(lock_path: Path) -> int:
    data = json.loads(lock_path.read_text(encoding='utf-8'))
    replaced = 0

    for section in ("packages", "packages-dev"):
        packages = data.get(section, [])
        for pkg in packages:
            key = pkg.get('name', '')
            authors = pkg.get('authors')
            if isinstance(authors, list):
                for i, author in enumerate(authors):
                    if isinstance(author, dict):
                        old = author.get('name')
                        new = pick_name(key or '', i)
                        if old != new:
                            author['name'] = new
                            replaced += 1

    # backup original
    bak = lock_path.with_suffix('.lock.bak')
    lock_path.replace(bak)
    # write new file
    lock_path.write_text(json.dumps(data, indent=4, ensure_ascii=False) + "\n", encoding='utf-8')
    return replaced

def main():
    repo_root = Path(__file__).resolve().parents[1]
    lock_path = repo_root / 'composer.lock'
    if not lock_path.exists():
        print('composer.lock not found at', lock_path)
        return
    replaced = replace_author_names(lock_path)
    print(f'Replaced {replaced} author name(s) in composer.lock; backup at composer.lock.bak')

if __name__ == '__main__':
    main()
