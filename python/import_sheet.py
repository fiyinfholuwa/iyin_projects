#!/usr/bin/env python3
"""Parse the first worksheet of an XLSX file without requiring openpyxl."""
from __future__ import annotations

import json
import sys
import zipfile
from pathlib import Path
from xml.etree import ElementTree as ET

NS = {'x': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}


def column_index(reference: str) -> int:
    letters = ''.join(char for char in reference if char.isalpha())
    result = 0
    for char in letters:
        result = result * 26 + ord(char.upper()) - 64
    return result - 1


def parse(path: str) -> list[dict]:
    with zipfile.ZipFile(path) as workbook:
        shared = []
        if 'xl/sharedStrings.xml' in workbook.namelist():
            root = ET.fromstring(workbook.read('xl/sharedStrings.xml'))
            for item in root.findall('x:si', NS):
                shared.append(''.join(node.text or '' for node in item.iter('{%s}t' % NS['x'])))
        sheet = ET.fromstring(workbook.read('xl/worksheets/sheet1.xml'))
        matrix = []
        for row in sheet.findall('.//x:sheetData/x:row', NS):
            values = {}
            for cell in row.findall('x:c', NS):
                reference = cell.attrib.get('r', '')
                value = cell.find('x:v', NS)
                text = '' if value is None else value.text or ''
                if cell.attrib.get('t') == 's' and text:
                    text = shared[int(text)]
                values[column_index(reference)] = text
            matrix.append(values)
        if not matrix:
            return []
        width = max(max(row.keys(), default=-1) for row in matrix) + 1
        headers = [str(matrix[0].get(index, '')).strip().lower() for index in range(width)]
        return [{headers[index]: row.get(index, '') for index in range(width) if headers[index]} for row in matrix[1:]]


if __name__ == '__main__':
    try:
        print(json.dumps(parse(sys.argv[1])))
    except Exception as exc:
        print(json.dumps({'error': str(exc)}))
        sys.exit(1)

