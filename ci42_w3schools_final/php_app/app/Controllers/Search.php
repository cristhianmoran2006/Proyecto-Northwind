<?php
namespace App\Controllers;

/**
 * Endpoints AJAX de búsqueda en tiempo real para todas las tablas
 * Devuelven HTML parcial (filas <tr>) listo para inyectar en el tbody.
 */
class Search extends BaseController
{
    public function products()
    {
        $q   = trim((string) $this->request->getGet('q'));
        $cat = (int) $this->request->getGet('cat');
        $sup = (int) $this->request->getGet('sup');

        $b = \Config\Database::connect()->table('products p')
            ->select('p.ProductID, p.ProductName, p.Unit, p.Price, p.Stock, p.ImageURL, c.CategoryName, s.SupplierName, p.CategoryID, p.SupplierID')
            ->join('categories c', 'c.CategoryID = p.CategoryID', 'left')
            ->join('suppliers s', 's.SupplierID = p.SupplierID', 'left');
        if ($q !== '') {
            $b->groupStart()->like('p.ProductName', $q)->orLike('p.Unit', $q)
              ->orLike('c.CategoryName', $q)->orLike('s.SupplierName', $q)->groupEnd();
        }
        if ($cat > 0) $b->where('p.CategoryID', $cat);
        if ($sup > 0) $b->where('p.SupplierID', $sup);
        $rows = $b->orderBy('p.ProductID', 'DESC')->get(200)->getResultArray();

        $role = session()->get('user.role');
        $canEdit = in_array($role, ['admin','empleado'], true);
        $canDel  = $role === 'admin';

        $html = '';
        foreach ($rows as $r) {
            $stock = (int) ($r['Stock'] ?? 0);
            $stockClass = $stock<=0?'status-cancelado':($stock<20?'status-pendiente':'status-entregado');
            $html .= '<tr data-testid="row-product-' . (int)$r['ProductID'] . '">';
            $html .= '<td style="width:60px;">';
            if (!empty($r['ImageURL'])) {
                $html .= '<div style="width:48px;height:48px;border-radius:10px;background-image:url(\'' . esc($r['ImageURL'], 'attr') . '\');background-size:cover;background-position:center;"></div>';
            } else {
                $html .= '<div style="width:48px;height:48px;border-radius:10px;background:var(--bg-2);display:flex;align-items:center;justify-content:center;color:var(--text-faint);"><i class="fa-solid fa-box"></i></div>';
            }
            $html .= '</td>';
            $html .= '<td><strong>' . esc($r['ProductName']) . '</strong><div style="font-size:.74rem;color:var(--text-muted);font-family:var(--font-mono);">#' . (int)$r['ProductID'] . ' · ' . esc($r['Unit']) . '</div></td>';
            $html .= '<td><span class="badge badge-info">' . esc($r['CategoryName'] ?? '-') . '</span></td>';
            $html .= '<td>' . esc($r['SupplierName'] ?? '-') . '</td>';
            $html .= '<td><span class="status-pill ' . $stockClass . '">' . $stock . ' u.</span></td>';
            $html .= '<td><strong class="tabular">$ ' . number_format((float)$r['Price'], 2) . '</strong></td>';
            $html .= '<td class="actions">';
            if ($canEdit) {
                $html .= '<a class="btn btn-sm btn-secondary" href="' . base_url('products/editar/' . $r['ProductID']) . '" data-testid="btn-edit-' . (int)$r['ProductID'] . '"><i class="fa-solid fa-pen"></i></a>';
            }
            if ($canDel) {
                $html .= ' <a class="btn btn-sm btn-danger" href="' . base_url('products/delete/' . $r['ProductID']) . '" onclick="return confirm(\'¿Eliminar?\')" data-testid="btn-delete-' . (int)$r['ProductID'] . '"><i class="fa-solid fa-trash"></i></a>';
            }
            $html .= '</td></tr>';
        }
        if (empty($rows)) {
            $html = '<tr><td colspan="7" class="empty">No se encontraron productos.</td></tr>';
        }
        return $this->response->setJSON(['html' => $html, 'count' => count($rows)]);
    }

    public function customers()
    {
        $q = trim((string) $this->request->getGet('q'));
        $country = trim((string) $this->request->getGet('country'));
        $b = \Config\Database::connect()->table('customers');
        if ($q !== '') {
            $b->groupStart()->like('CustomerName', $q)->orLike('ContactName', $q)
              ->orLike('City', $q)->orLike('Country', $q)->orLike('Address', $q)->groupEnd();
        }
        if ($country !== '') $b->where('Country', $country);
        $rows = $b->orderBy('CustomerID', 'DESC')->get(300)->getResultArray();

        $role = session()->get('user.role');
        $canEdit = in_array($role, ['admin','empleado'], true);
        $canDel  = $role === 'admin';

        $html = '';
        foreach ($rows as $r) {
            $html .= '<tr>';
            if (!empty($r['Photo'])) {
                $html .= '<td><img src="' . base_url('uploads/' . $r['Photo']) . '" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--bg);"></td>';
            } else {
                $html .= '<td><div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--coral),var(--sun));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;">' . esc(strtoupper(substr($r['ContactName']??'?',0,1))) . '</div></td>';
            }
            $html .= '<td>' . (int)$r['CustomerID'] . '</td>';
            $html .= '<td><strong>' . esc($r['CustomerName']) . '</strong><br><span style="font-size:.78rem;color:var(--text-muted);">' . esc($r['Address']) . '</span></td>';
            $html .= '<td>' . esc($r['ContactName']) . '</td>';
            $html .= '<td>' . esc($r['City']) . ' · <span style="font-family:var(--font-mono);font-size:.78rem;">' . esc($r['PostalCode']) . '</span></td>';
            $html .= '<td><span class="badge badge-info">' . esc($r['Country']) . '</span></td>';
            $html .= '<td class="actions">';
            if ($canEdit) $html .= '<a class="btn btn-sm btn-secondary" href="' . base_url('customers/editar/' . $r['CustomerID']) . '"><i class="fa-solid fa-pen"></i></a>';
            if ($canDel) $html .= ' <a class="btn btn-sm btn-danger" href="' . base_url('customers/delete/' . $r['CustomerID']) . '?reason=Eliminación%20directa" onclick="return confirm(\'¿Eliminar? Quedará registrado en bitácora.\')"><i class="fa-solid fa-trash"></i></a>';
            $html .= '</td></tr>';
        }
        if (empty($rows)) $html = '<tr><td colspan="7" class="empty">Sin resultados.</td></tr>';
        return $this->response->setJSON(['html' => $html, 'count' => count($rows)]);
    }

    public function employees()
    {
        $q = trim((string) $this->request->getGet('q'));
        $b = \Config\Database::connect()->table('employees');
        if ($q !== '') {
            $b->groupStart()->like('LastName', $q)->orLike('FirstName', $q)->orLike('Notes', $q)->groupEnd();
        }
        $rows = $b->orderBy('EmployeeID', 'DESC')->get(300)->getResultArray();
        $canDel = session()->get('user.role') === 'admin';

        $html = '';
        foreach ($rows as $r) {
            $html .= '<tr>';
            if (!empty($r['Photo'])) {
                $html .= '<td><img src="' . base_url('uploads/' . $r['Photo']) . '" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--bg);"></td>';
            } else {
                $html .= '<td><div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--ocean),var(--plum));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;">' . esc(strtoupper(substr($r['FirstName']??'?',0,1) . substr($r['LastName']??'',0,1))) . '</div></td>';
            }
            $html .= '<td>' . (int)$r['EmployeeID'] . '</td>';
            $html .= '<td><strong>' . esc($r['LastName']) . '</strong></td>';
            $html .= '<td>' . esc($r['FirstName']) . '</td>';
            $html .= '<td>' . esc($r['BirthDate']) . '</td>';
            $html .= '<td style="max-width:380px;">' . esc(mb_strimwidth($r['Notes'] ?? '', 0, 120, '...')) . '</td>';
            $html .= '<td class="actions">';
            if ($canDel) {
                $html .= '<a class="btn btn-sm btn-secondary" href="' . base_url('employees/editar/' . $r['EmployeeID']) . '"><i class="fa-solid fa-pen"></i></a>';
                $html .= ' <a class="btn btn-sm btn-danger" href="' . base_url('employees/delete/' . $r['EmployeeID']) . '" onclick="return confirm(\'¿Eliminar?\')"><i class="fa-solid fa-trash"></i></a>';
            }
            $html .= '</td></tr>';
        }
        if (empty($rows)) $html = '<tr><td colspan="7" class="empty">Sin resultados.</td></tr>';
        return $this->response->setJSON(['html' => $html, 'count' => count($rows)]);
    }

    public function generic($table)
    {
        $cfg = [
            'categories' => ['pk' => 'CategoryID', 'cols' => ['CategoryID','CategoryName','Description'], 'search' => ['CategoryName','Description'], 'titles' => ['#','Categoría','Descripción']],
            'suppliers'  => ['pk' => 'SupplierID', 'cols' => ['SupplierID','SupplierName','ContactName','City','Country','Phone'], 'search' => ['SupplierName','ContactName','City','Country','Phone'], 'titles' => ['#','Proveedor','Contacto','Ciudad','País','Teléfono']],
            'employees'  => ['pk' => 'EmployeeID', 'cols' => ['EmployeeID','LastName','FirstName','BirthDate','Notes'], 'search' => ['LastName','FirstName','Notes'], 'titles' => ['#','Apellido','Nombre','Nacimiento','Notas']],
            'shippers'   => ['pk' => 'ShipperID', 'cols' => ['ShipperID','ShipperName','Phone'], 'search' => ['ShipperName','Phone'], 'titles' => ['#','Empresa','Teléfono']],
        ];
        if (!isset($cfg[$table])) return $this->response->setJSON(['html' => '', 'count' => 0]);
        $c = $cfg[$table];
        $q = trim((string) $this->request->getGet('q'));
        $b = \Config\Database::connect()->table($table);
        if ($q !== '') {
            $b->groupStart();
            foreach ($c['search'] as $i => $col) {
                if ($i === 0) $b->like($col, $q);
                else $b->orLike($col, $q);
            }
            $b->groupEnd();
        }
        $rows = $b->orderBy($c['pk'], 'DESC')->get(300)->getResultArray();

        $role = session()->get('user.role');
        $canEdit = in_array($role, ['admin','empleado'], true);
        $canDel  = $role === 'admin';

        $html = '';
        foreach ($rows as $r) {
            $html .= '<tr>';
            foreach ($c['cols'] as $i => $col) {
                $val = $r[$col] ?? '';
                if ($i === 1) $val = '<strong>' . esc($val) . '</strong>';
                else $val = esc($val);
                $html .= '<td>' . $val . '</td>';
            }
            $html .= '<td class="actions">';
            if ($canEdit) $html .= '<a class="btn btn-sm btn-secondary" href="' . base_url($table . '/editar/' . $r[$c['pk']]) . '"><i class="fa-solid fa-pen"></i></a>';
            if ($canDel) $html .= ' <a class="btn btn-sm btn-danger" href="' . base_url($table . '/delete/' . $r[$c['pk']]) . '" onclick="return confirm(\'¿Eliminar?\')"><i class="fa-solid fa-trash"></i></a>';
            $html .= '</td></tr>';
        }
        if (empty($rows)) $html = '<tr><td colspan="' . (count($c['cols']) + 1) . '" class="empty">Sin resultados.</td></tr>';
        return $this->response->setJSON(['html' => $html, 'count' => count($rows)]);
    }
}
